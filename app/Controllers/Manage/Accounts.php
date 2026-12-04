<?php
namespace App\Controllers\Manage;
use RuntimeException;
class Accounts extends Portal {
    public function index(){
        $db=db_connect();$q=trim((string)$this->request->getGet('q'));
        $b=$db->table('users u')->select('u.id,u.name,u.email,u.phone,u.status,u.role_id,r.role_name')->join('roles r','r.id=u.role_id');
        if($q!=='')$b->groupStart()->like('u.name',$q)->orLike('u.email',$q)->groupEnd();
        return $this->portal('users',['title'=>'Pengguna','rows'=>$b->orderBy('u.name')->get()->getResultArray(),'q'=>$q,'roles'=>$db->table('roles')->get()->getResultArray()]);
    }
    public function save(int $id=0){
        $rules=['name'=>'required|min_length[2]|max_length[100]','email'=>'required|valid_email|max_length[150]','phone'=>'permit_empty|regex_match[/^\+?[0-9]{8,15}$/]','role_id'=>'required|is_natural_no_zero','status'=>'required|in_list[active,inactive]','password'=>($id?'permit_empty':'required').'|min_length[8]|max_length[128]'];
        if(!$this->validate($rules))return $this->invalid();
        $db=db_connect();$d=$this->request->getPost(['name','email','phone','role_id','status']);$d['name']=trim($d['name']);$d['email']=strtolower(trim($d['email']));$pw=(string)$this->request->getPost('password');
        $db->transBegin();try{
            // Serialize account and role changes using the role rows.
            $roles=$db->query('SELECT * FROM roles ORDER BY id FOR UPDATE')->getResultArray();$names=array_column($roles,'role_name','id');
            $newRole=$names[$d['role_id']]??null;if(!$newRole)throw new RuntimeException('Role tidak valid.');
            $old=$id?$db->query('SELECT * FROM users WHERE id=? FOR UPDATE',[$id])->getRowArray():null;
            if($id&&!$old)throw new RuntimeException('Akun tidak ditemukan.');
            $dup=$db->table('users')->where('email',$d['email']);if($id)$dup->where('id !=',$id);if($dup->countAllResults())throw new RuntimeException('Email sudah digunakan.');
            if($old){
                if($id===(int)session('uid')&&($newRole!=='admin'||$d['status']!=='active'))throw new RuntimeException('Akun admin sendiri tidak dapat dinonaktifkan atau diturunkan rolenya.');
                if(($names[$old['role_id']]??'')==='admin'&&($newRole!=='admin'||$d['status']!=='active')){
                    if(!$db->table('users u')->join('roles r','r.id=u.role_id')->where('r.role_name','admin')->where('u.status','active')->where('u.id !=',$id)->countAllResults())throw new RuntimeException('Minimal satu admin aktif diperlukan.');
                }
                if($newRole!=='organizer'&&$db->table('events')->where('organizer_id',$id)->countAllResults())throw new RuntimeException('Pindahkan kepemilikan acara sebelum mengubah role organizer.');
                if($newRole!=='officer')$db->table('event_officers')->where('officer_id',$id)->delete();
                if((int)$old['role_id']!==(int)$d['role_id']||$old['status']!==$d['status']||$pw!=='')$d+=['session_version'=>(int)$old['session_version']+1,'reset_hash'=>null,'reset_expires'=>null];
            }
            if($pw!=='')$d['password']=password_hash($pw,PASSWORD_DEFAULT);
            if($id)$db->table('users')->where('id',$id)->update($d);else{$db->table('users')->insert($d);$id=(int)$db->insertID();}
            if(!$db->transStatus())throw new RuntimeException('Akun gagal disimpan.');$db->transCommit();
        }catch(\Throwable $ex){$db->transRollback();log_message('error',$ex->getMessage());return $this->fail($ex instanceof RuntimeException&&get_class($ex)===RuntimeException::class?$ex->getMessage():'Akun gagal disimpan.');}
        audit('user.saved','User '.$id);return $this->ok('manage/users','Akun tersimpan. Perubahan hak akses berlaku pada request berikutnya.');
    }
    public function assignments(){
        $db=db_connect();return $this->portal('assignments',['title'=>'Penugasan petugas','events'=>$db->table('events')->orderBy('event_date')->get()->getResultArray(),'officers'=>$db->table('users u')->select('u.id,u.name,u.email')->join('roles r','r.id=u.role_id')->where('r.role_name','officer')->where('u.status','active')->get()->getResultArray(),'rows'=>$db->table('event_officers a')->select('a.*,e.event_name,u.name,u.status')->join('events e','e.id=a.event_id')->join('users u','u.id=a.officer_id')->orderBy('a.id','DESC')->get()->getResultArray()]);
    }
    public function assign(){
        if(!$this->validate(['event_id'=>'required|is_natural_no_zero','officer_id'=>'required|is_natural_no_zero']))return $this->invalid();
        $db=db_connect();$eid=(int)$this->request->getPost('event_id');$uid=(int)$this->request->getPost('officer_id');$db->transBegin();try{
            $u=$db->query('SELECT u.*,r.role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=? FOR UPDATE',[$uid])->getRowArray();
            if(!$u||$u['role_name']!=='officer'||$u['status']!=='active')throw new RuntimeException('Petugas aktif tidak ditemukan.');
            if(!$db->table('events')->where('id',$eid)->where('status !=','archived')->countAllResults())throw new RuntimeException('Acara tidak tersedia.');
            if(!$db->table('event_officers')->where('event_id',$eid)->where('officer_id',$uid)->countAllResults())$db->table('event_officers')->insert(['event_id'=>$eid,'officer_id'=>$uid]);
            if(!$db->transStatus())throw new RuntimeException('Penugasan gagal.');$db->transCommit();
        }catch(\Throwable $ex){$db->transRollback();return $this->fail('Penugasan gagal. Periksa acara dan petugas aktif.');}
        audit('officer.assigned','Event '.$eid.' / User '.$uid);return $this->ok('manage/assignments','Petugas ditugaskan.');
    }
    public function unassign(int $id){$db=db_connect();$db->table('event_officers')->where('id',$id)->delete();audit('officer.unassigned','Assignment '.$id);return $this->ok('manage/assignments','Penugasan dicabut.');}
    public function settingsPage(){return $this->portal('settings',['title'=>'Pengaturan','s'=>settings()]);}
    public function saveSettings(){
        $rules=['admin_fee'=>'required|is_natural|less_than_equal_to[1000000]','expiry_minutes'=>'required|is_natural_no_zero|less_than_equal_to[120]','review_required'=>'required|in_list[0,1]','checkin_early_hours'=>'required|is_natural|less_than_equal_to[168]'];
        if(!$this->validate($rules))return $this->invalid();$db=db_connect();$db->transBegin();try{foreach($this->request->getPost(array_keys($rules)) as $key=>$v)$db->query('INSERT INTO settings(setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?',[$key,(string)$v,(string)$v]);if(!$db->transStatus())throw new RuntimeException('Gagal menyimpan.');$db->transCommit();}catch(\Throwable $e){$db->transRollback();return $this->fail('Pengaturan gagal disimpan.');}audit('settings.updated');return $this->ok('manage/settings','Pengaturan tersimpan untuk transaksi berikutnya.');
    }
    public function activity(){return $this->portal('activity',['title'=>'Log aktivitas','rows'=>db_connect()->table('activity_logs a')->select('a.*,u.name')->join('users u','u.id=a.user_id','left')->orderBy('a.id','DESC')->limit(200)->get()->getResultArray()]);}
}
