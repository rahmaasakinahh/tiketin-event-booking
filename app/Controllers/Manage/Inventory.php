<?php
namespace App\Controllers\Manage;
use RuntimeException;
class Inventory extends Portal {
    public function index(){
        $q=trim((string)$this->request->getGet('q'));$b=scope_events(db_connect()->table('events')->select('events.*, event_categories.category_name, users.name AS organizer')->join('event_categories','event_categories.id=events.category_id')->join('users','users.id=events.organizer_id'));
        if($q!=='')$b->like('events.event_name',$q);
        return $this->portal('events',['title'=>'Kelola acara','rows'=>$b->orderBy('event_date')->get()->getResultArray(),'q'=>$q]);
    }
    public function form(int $id=0){
        $db=db_connect();$e=$id?$this->event($id):[];
        $categories=$db->table('event_categories')->orderBy('category_name')->get()->getResultArray();
        $organizers=$db->table('users u')->select('u.id,u.name')->join('roles r','r.id=u.role_id')->where('r.role_name','organizer')->where('u.status','active')->get()->getResultArray();
        return $this->portal('event_form',['title'=>$id?'Edit acara':'Buat acara','e'=>$e,'categories'=>$categories,'organizers'=>$organizers]);
    }
    public function save(int $id=0){
        $db=db_connect();$old=$id?$this->event($id):[];
        $rules=['event_name'=>'required|min_length[5]|max_length[150]','category_id'=>'required|is_natural_no_zero','description'=>'required|max_length[10000]','event_date'=>'required|valid_date[Y-m-d]','start_time'=>'required|valid_date[H:i]','end_time'=>'required|valid_date[H:i]','venue'=>'required|max_length[150]','address'=>'required|max_length[255]','city'=>'required|max_length[80]','status'=>'required|in_list[draft,review,published,archived]'];
        if(!$this->validate($rules))return $this->invalid();
        $d=$this->request->getPost(array_keys($rules));
        if($d['end_time']<=$d['start_time'])return $this->fail('Waktu selesai harus setelah waktu mulai.');
        if(!$db->table('event_categories')->where('id',$d['category_id'])->countAllResults())return $this->fail('Kategori tidak ditemukan.');
        $organizer=current_role()==='admin'?(int)$this->request->getPost('organizer_id'):(int)session('uid');
        if(!$db->table('users u')->join('roles r','r.id=u.role_id')->where('u.id',$organizer)->where('r.role_name','organizer')->where('u.status','active')->countAllResults())return $this->fail('Penyelenggara tidak valid.');
        $d['organizer_id']=$organizer;
        if(current_role()==='organizer'&&settings()['review_required']==='1'&&$d['status']==='published')$d['status']='review';
        if($d['status']==='published'&&(!$id||!$db->table('ticket_categories')->where('event_id',$id)->where('status','active')->countAllResults()))return $this->fail('Tambahkan kategori tiket aktif sebelum publikasi.');
        $d['slug']=$old['slug']??(strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$d['event_name']),'-')).'-'.bin2hex(random_bytes(4)));
        $file=$this->request->getFile('poster');$newPath=null;
        if($file&&$file->getError()!==UPLOAD_ERR_NO_FILE){
            if(!$file->isValid()||$file->getSize()>2097152||!in_array($file->getMimeType(),['image/jpeg','image/png','image/webp'],true)||!@getimagesize($file->getTempName()))return $this->fail('Poster harus JPG, PNG atau WebP maksimal 2 MB.');
            $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$file->getMimeType()];$name=bin2hex(random_bytes(16)).'.'.$ext;
            $dir=FCPATH.'uploads/posters';if(!is_dir($dir))mkdir($dir,0755,true);$file->move($dir,$name);$newPath='uploads/posters/'.$name;$d['poster']=$newPath;
        }
        try{if($id){$db->table('events')->where('id',$id)->update($d);}else{$db->table('events')->insert($d);$id=(int)$db->insertID();}}catch(\Throwable $ex){if($newPath)@unlink(FCPATH.$newPath);log_message('error',$ex->getMessage());return $this->fail('Acara gagal disimpan.');}
        if($newPath&&!empty($old['poster'])&&preg_match('~^uploads/posters/[a-f0-9]{32}\.(jpg|png|webp)$~D',$old['poster']))@unlink(FCPATH.$old['poster']);
        audit('event.saved','Event '.$id);return $this->ok('manage/events/'.$id.'/tickets','Acara tersimpan.');
    }
    public function archive(int $id){$this->event($id);db_connect()->table('events')->where('id',$id)->update(['status'=>'archived']);audit('event.archived','Event '.$id);return $this->ok('manage/events','Acara diarsipkan.');}
    public function tickets(int $id){$e=$this->event($id);return $this->portal('tiers',['title'=>'Kategori tiket','e'=>$e,'rows'=>db_connect()->table('ticket_categories')->where('event_id',$id)->orderBy('price')->get()->getResultArray()]);}
    public function saveTier(int $eventId,int $id=0){
        $e=$this->event($eventId);$db=db_connect();
        $rules=['ticket_name'=>'required|max_length[100]','price'=>'required|is_natural|less_than_equal_to[100000000]','quota'=>'required|is_natural_no_zero|less_than_equal_to[1000000]','max_per_order'=>'required|is_natural_no_zero|less_than_equal_to[20]','sale_start'=>'required','sale_end'=>'required','status'=>'required|in_list[active,inactive]'];
        if(!$this->validate($rules))return $this->invalid();$d=$this->request->getPost(array_keys($rules));
        foreach(['sale_start','sale_end'] as $k){$dt=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$d[$k]);if(!$dt||$dt->format('Y-m-d\TH:i')!==$d[$k])return $this->fail('Tanggal penjualan tidak valid.');$d[$k]=$dt->format('Y-m-d H:i:s');}
        if($d['sale_end']<=$d['sale_start']||$d['sale_end']>$e['event_date'].' '.$e['start_time']||(int)$d['max_per_order']>(int)$d['quota'])return $this->fail('Periode atau batas pembelian tidak valid.');
        $db->transBegin();try{
            $db->query('SELECT id FROM events WHERE id=? FOR UPDATE',[$eventId]);
            if($id){$t=$db->query('SELECT * FROM ticket_categories WHERE id=? AND event_id=? FOR UPDATE',[$id,$eventId])->getRowArray();if(!$t)throw new RuntimeException('Kategori tiket tidak ditemukan.');if((int)$d['quota']<(int)$t['reserved_qty']+(int)$t['sold_qty'])throw new RuntimeException('Kuota tidak boleh kurang dari reservasi dan penjualan.');}
            $q=$db->table('ticket_categories')->where('event_id',$eventId)->where('ticket_name',$d['ticket_name']);if($id)$q->where('id !=',$id);if($q->countAllResults())throw new RuntimeException('Nama tiket sudah digunakan.');
            if($id)$db->table('ticket_categories')->where('id',$id)->where('event_id',$eventId)->update($d);else $db->table('ticket_categories')->insert($d+['event_id'=>$eventId]);
            if(!$db->transStatus())throw new RuntimeException('Kategori tiket gagal disimpan.');$db->transCommit();
        }catch(\Throwable $ex){$db->transRollback();return $this->fail($ex instanceof RuntimeException?$ex->getMessage():'Kategori tiket gagal disimpan.');}
        audit('ticket.saved','Event '.$eventId);return $this->ok('manage/events/'.$eventId.'/tickets','Kategori tiket tersimpan.');
    }
    public function removeTier(int $eventId,int $id){$this->event($eventId);$db=db_connect();$db->transBegin();try{$db->query('SELECT id FROM events WHERE id=? FOR UPDATE',[$eventId]);$t=$db->query('SELECT * FROM ticket_categories WHERE id=? AND event_id=? FOR UPDATE',[$id,$eventId])->getRowArray();if(!$t)throw new RuntimeException('Tiket tidak ditemukan.');if($db->table('booking_items')->where('ticket_category_id',$id)->countAllResults())$db->table('ticket_categories')->where('id',$id)->update(['status'=>'inactive']);else $db->table('ticket_categories')->where('id',$id)->delete();if(!$db->transStatus())throw new RuntimeException('Gagal menghapus tiket.');$db->transCommit();}catch(\Throwable $ex){$db->transRollback();return $this->fail('Tiket gagal dihapus.');}audit('ticket.removed','Ticket '.$id);return $this->ok('manage/events/'.$eventId.'/tickets','Tiket dihapus atau dinonaktifkan jika memiliki riwayat.');}
    public function categories(){return $this->portal('categories',['title'=>'Kategori acara','rows'=>db_connect()->table('event_categories')->orderBy('category_name')->get()->getResultArray()]);}
    public function saveCategory(int $id=0){if(!$this->validate(['category_name'=>'required|max_length[80]','description'=>'permit_empty|max_length[255]']))return $this->invalid();$db=db_connect();$d=$this->request->getPost(['category_name','description']);$q=$db->table('event_categories')->where('category_name',$d['category_name']);if($id)$q->where('id !=',$id);if($q->countAllResults())return $this->fail('Kategori sudah ada.');if($id){if(!$db->table('event_categories')->where('id',$id)->countAllResults())$this->missing();$db->table('event_categories')->where('id',$id)->update($d);}else $db->table('event_categories')->insert($d);audit('category.saved',$d['category_name']);return $this->ok('manage/categories','Kategori tersimpan.');}
    public function deleteCategory(int $id){$db=db_connect();if($db->table('events')->where('category_id',$id)->countAllResults())return $this->fail('Kategori masih digunakan oleh acara.');try{$db->table('event_categories')->where('id',$id)->delete();}catch(\Throwable $e){return $this->fail('Kategori masih digunakan.');}audit('category.deleted','Kategori '.$id);return $this->ok('manage/categories','Kategori dihapus.');}
}
