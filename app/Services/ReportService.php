<?php
namespace App\Services;
class ReportService {
    public const TYPES=['events'=>'Daftar acara','sales'=>'Penjualan tiket','payments'=>'Transaksi pembayaran','revenue'=>'Pendapatan per acara','tiers'=>'Penjualan per kategori tiket','participants'=>'Daftar peserta','attendance'=>'Kehadiran peserta'];
    public const LIMIT=10000;
    private function restrict($q,string $eventColumn,int $event,string $dateColumn,string $from,string $to){
        scope_events($q,$eventColumn);
        if($event>0)$q->where($eventColumn,$event);
        if($from!=='')$q->where($dateColumn.' >=',$from);
        if($to!=='')$q->where($dateColumn.' <',date('Y-m-d',strtotime($to.' +1 day')));
        return $q;
    }
    public function build(string $type,int $event,string $from,string $to):array{
        $db=db_connect();$numeric=[];
        switch($type){
            case 'events':
                $columns=['Acara','Kategori','Organizer','Tanggal','Lokasi','Status'];
                $q=$db->table('events e')->select('e.event_name,c.category_name,u.name,e.event_date,e.venue,e.status')->join('event_categories c','c.id=e.category_id')->join('users u','u.id=e.organizer_id')->orderBy('e.event_date');
                $this->restrict($q,'e.id',$event,'e.event_date',$from,$to);$dateLabel='Tanggal acara';break;
            case 'sales':
                $columns=['Booking','Acara','Kategori tiket','Jumlah','Harga satuan (Rp)','Subtotal (Rp)','Tanggal lunas'];$numeric=[3,4,5];
                $q=$db->table('booking_items i')->select('b.booking_code,e.event_name,i.ticket_name,i.quantity,i.unit_price,i.subtotal,b.paid_at')->join('bookings b','b.id=i.booking_id')->join('events e','e.id=b.event_id')->where('b.status','paid')->orderBy('b.paid_at','DESC');
                $this->restrict($q,'b.event_id',$event,'b.paid_at',$from,$to);$dateLabel='Tanggal pembayaran lunas';break;
            case 'payments':
                $columns=['Referensi','Booking','Acara','Metode','Nominal (Rp)','Status','Dibuat','Lunas'];$numeric=[4];
                $q=$db->table('payments p')->select('p.payment_reference,b.booking_code,e.event_name,p.payment_method,p.amount,p.payment_status,p.created_at,p.paid_at')->join('bookings b','b.id=p.booking_id')->join('events e','e.id=b.event_id')->orderBy('p.created_at','DESC');
                $this->restrict($q,'b.event_id',$event,'p.created_at',$from,$to);$dateLabel='Tanggal transaksi dibuat';break;
            case 'revenue':
                $columns=['Acara','Booking lunas','Penjualan tiket (Rp)','Biaya layanan (Rp)','Diskon (Rp)','Total (Rp)'];$numeric=[1,2,3,4,5];
                $q=$db->table('bookings b')->select('e.event_name,COUNT(*) AS bookings,SUM(b.subtotal) AS subtotal,SUM(b.admin_fee) AS fees,SUM(b.discount) AS discounts,SUM(b.total_amount) AS total',false)->join('events e','e.id=b.event_id')->where('b.status','paid')->groupBy(['e.id','e.event_name'])->orderBy('total','DESC');
                $this->restrict($q,'b.event_id',$event,'b.paid_at',$from,$to);$dateLabel='Tanggal pembayaran lunas';break;
            case 'tiers':
                $columns=['Acara','Kategori tiket','Tiket terjual','Pendapatan tiket (Rp)'];$numeric=[2,3];
                $q=$db->table('booking_items i')->select('e.event_name,i.ticket_name,SUM(i.quantity) AS quantity,SUM(i.subtotal) AS revenue',false)->join('bookings b','b.id=i.booking_id')->join('events e','e.id=b.event_id')->where('b.status','paid')->groupBy(['e.id','e.event_name','i.ticket_category_id','i.ticket_name'])->orderBy('e.event_name')->orderBy('i.ticket_name');
                $this->restrict($q,'b.event_id',$event,'b.paid_at',$from,$to);$dateLabel='Tanggal pembayaran lunas';break;
            case 'participants':
                $columns=['Acara','Kode tiket','Peserta','Email','Kategori tiket','Status tiket','Terbit'];
                $q=$db->table('e_tickets t')->select('e.event_name,t.ticket_code,t.attendee_name,t.attendee_email,i.ticket_name,t.status,t.issued_at')->join('booking_items i','i.id=t.booking_item_id')->join('bookings b','b.id=i.booking_id')->join('events e','e.id=b.event_id')->where('b.status','paid')->orderBy('e.event_name')->orderBy('t.id');
                $this->restrict($q,'b.event_id',$event,'t.issued_at',$from,$to);$dateLabel='Tanggal e-ticket terbit';break;
            case 'attendance':
                $columns=['Acara','Kode tiket','Peserta','Kategori tiket','Kehadiran','Waktu check-in'];
                $q=$db->table('e_tickets t')->select("e.event_name,t.ticket_code,t.attendee_name,i.ticket_name,CASE WHEN t.status='used' THEN 'Hadir' ELSE 'Belum hadir' END AS attendance,t.used_at",false)->join('booking_items i','i.id=t.booking_item_id')->join('bookings b','b.id=i.booking_id')->join('events e','e.id=b.event_id')->where('b.status','paid')->where('t.status !=','cancelled')->orderBy('e.event_name')->orderBy('t.id');
                $this->restrict($q,'b.event_id',$event,'e.event_date',$from,$to);$dateLabel='Tanggal acara (status kehadiran saat ini)';break;
            default: throw new \InvalidArgumentException('Jenis laporan tidak valid.');
        }
        $rows=$q->limit(self::LIMIT+1)->get()->getResultArray();
        $overflow=count($rows)>self::LIMIT;$rows=array_slice($rows,0,self::LIMIT);
        $rows=array_map(static function($r)use($numeric){$v=array_values($r);foreach($numeric as $i)$v[$i]=(int)$v[$i];return $v;},$rows);
        return ['heading'=>self::TYPES[$type],'columns'=>$columns,'rows'=>$rows,'numeric'=>$numeric,'dateLabel'=>$dateLabel,'overflow'=>$overflow];
    }
}
