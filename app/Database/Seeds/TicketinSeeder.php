<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
use App\Services\{BookingService,PaymentService};
class TicketinSeeder extends Seeder {
    public function run(){
        helper('ticketin'); date_default_timezone_set('Asia/Jakarta');
        if($this->db->table('roles')->countAllResults())throw new \RuntimeException('Seeder hanya untuk database kosong. Jangan jalankan ulang pada database yang sudah berisi data.');
        $ids=[];$roles=[];
        foreach(['admin'=>'Super Admin','organizer'=>'Event Organizer','officer'=>'Ticket Officer','customer'=>'Customer'] as $r=>$label){$this->db->table('roles')->insert(['role_name'=>$r,'description'=>$label]);$roles[$r]=(int)$this->db->insertID();}
        $accounts=[['admin','admin','Admin Tiketin'],['organizer','organizer','Nightshift Collective'],['organizer2','organizer','Studio Sirkuit'],['officer','officer','Raka Gate Crew'],['officer2','officer','Dara Gate Crew'],['customer','customer','Naya Pratama'],['customer2','customer','Dimas Arya']];
        foreach($accounts as [$key,$role,$name]){$this->db->table('users')->insert(['role_id'=>$roles[$role],'name'=>$name,'email'=>$key.'@tiketin.test','password'=>password_hash('Tiketin123!',PASSWORD_DEFAULT),'phone'=>'081234567890']);$ids[$key]=(int)$this->db->insertID();}
        $cats=[];foreach(['Konser & Musik','Seminar & Workshop','Pendidikan','Festival & Pameran','Komunitas'] as $name){$this->db->table('event_categories')->insert(['category_name'=>$name,'description'=>'Temukan acara '.$name]);$cats[]=(int)$this->db->insertID();}
        foreach(['admin_fee'=>'5000','expiry_minutes'=>'15','review_required'=>'1','checkin_early_hours'=>'48'] as $k=>$v)$this->db->table('settings')->insert(['setting_key'=>$k,'setting_value'=>$v]);
        $events=[['Afterdark: Bass Frequency',0,'Surabaya','Warehouse 27',1,185000,'published'],['Neon District Live',0,'Jakarta','District Hall',14,250000,'published'],['Sonic Bloom Festival',3,'Bandung','Bloom Grounds',21,150000,'published'],['Midnight Radio Sessions',0,'Surabaya','Studio 09',28,95000,'published'],['Analog Club: Visual Lab',1,'Yogyakarta','Ruang Analog',10,85000,'published'],['Future Sound Forum',2,'Surabaya','Forum Hall',18,0,'published'],['Sunday Record Market',4,'Malang','Record Yard',12,0,'published'],['Electric Horizon',0,'Jakarta','Horizon Arena',35,300000,'published'],['Pulse / Art & Light',3,'Bandung','Lightspace',40,125000,'published'],['Stagecraft Workshop',1,'Surabaya','Studio Sirkuit',45,75000,'review'],['Signal Lost',0,'Surabaya','The Signal Room',50,120000,'draft']];
        $eventIds=[];$tierIds=[];
        foreach($events as $i=>[$name,$cat,$city,$venue,$offset,$price,$status]){
            $date=date('Y-m-d',strtotime('+'.$offset.' days'));
            $this->db->table('events')->insert(['organizer_id'=>$ids[$i%2?'organizer2':'organizer'],'category_id'=>$cats[$cat],'event_name'=>$name,'slug'=>strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$name),'-')),'description'=>'Acara demo TIKETIN. Nikmati pengalaman live, program pilihan, dan suasana komunitas. Seluruh jadwal, lokasi dan tiket pada seeder ini bersifat fiktif.','poster'=>'assets/posters/'.sprintf('%02d',$i+1).'.svg','event_date'=>$date,'start_time'=>'18:00:00','end_time'=>'22:00:00','venue'=>$venue,'address'=>'Lokasi simulasi, '.$city,'city'=>$city,'status'=>$status]);
            $eid=(int)$this->db->insertID();$eventIds[]=$eid;
            foreach($price?[['Early Access',$price,40],['Regular',$price+35000,120],['Backstage',$price+150000,20]]:[['General Admission',0,80]] as [$tier,$cost,$quota]){
                $this->db->table('ticket_categories')->insert(['event_id'=>$eid,'ticket_name'=>$tier,'price'=>$cost,'quota'=>$quota,'max_per_order'=>4,'sale_start'=>date('Y-m-d H:i:s',strtotime('-7 days')),'sale_end'=>$date.' 17:00:00']);
                if(!isset($tierIds[$i]))$tierIds[$i]=(int)$this->db->insertID();
            }
            $this->db->table('event_officers')->insert(['event_id'=>$eid,'officer_id'=>$ids[$i%2?'officer2':'officer']]);
        }
        $svc=new BookingService();$buyer=['customer_name'=>'Naya Pratama','customer_email'=>'customer@tiketin.test','customer_phone'=>'081234567890'];
        // seed transactions through the actual booking/payment services
        foreach([0,1,2,5] as $i){$b=$svc->create($ids['customer'],$eventIds[$i],[$tierIds[$i]=>2],$buyer,['Naya Pratama','Dimas Arya']);if($b['total_amount']>0){$p=$svc->createPayment($b['id'],$ids['customer'],'VA BCA');$body=json_encode(['event_id'=>code_id('EVT'),'reference'=>$p['payment_reference'],'booking_code'=>$b['booking_code'],'status'=>'paid','amount'=>(int)$p['amount']],JSON_THROW_ON_ERROR);[$http,$result]=(new PaymentService())->callback($body,PaymentService::sign($body));if($http!==200||$result!=='paid')throw new \RuntimeException('Seeder pembayaran gagal: '.$result);}}
        $b=$svc->create($ids['customer'],$eventIds[3],[$tierIds[3]=>1],$buyer,['Naya Pratama']);$svc->createPayment($b['id'],$ids['customer'],'QRIS');
        $b=$svc->create($ids['customer'],$eventIds[4],[$tierIds[4]=>1],$buyer,['Naya Pratama']);$this->db->table('bookings')->where('id',$b['id'])->update(['expired_at'=>date('Y-m-d H:i:s',time()-60)]);$svc->expireDue();
    }
}
