<?php
namespace App\Controllers\Manage;
class Dashboard extends Portal {
    public function index(){
        $db=db_connect();
        $events=scope_events($db->table('events'))->orderBy('event_date')->get()->getResultArray();
        $ids=array_column($events,'id');
        $stats=['Acara'=>count($events),'Tiket terjual'=>0,'Reservasi'=>0,'Pendapatan'=>0,'Check-in'=>0];$latest=[];$chart=[];
        if($ids){
            $stock=$db->table('ticket_categories')->selectSum('sold_qty')->selectSum('reserved_qty')->whereIn('event_id',$ids)->get()->getRowArray();
            $stats['Tiket terjual']=(int)$stock['sold_qty'];$stats['Reservasi']=(int)$stock['reserved_qty'];
            $stats['Pendapatan']=(int)$db->table('bookings')->selectSum('total_amount')->whereIn('event_id',$ids)->where('status','paid')->get()->getRowArray()['total_amount'];
            $stats['Check-in']=$db->table('check_ins')->whereIn('event_id',$ids)->where('status','accepted')->countAllResults();
            if(current_role()!=='officer'){
                $latest=$db->table('bookings b')->select('b.booking_code,b.total_amount,b.status,e.event_name')->join('events e','e.id=b.event_id')->whereIn('b.event_id',$ids)->orderBy('b.id','DESC')->limit(6)->get()->getResultArray();
                $chart=$db->table('bookings')->select('DATE(paid_at) AS day, SUM(total_amount) AS total',false)->whereIn('event_id',$ids)->where('status','paid')->where('paid_at >=',date('Y-m-d 00:00:00',strtotime('-13 days')))->groupBy('DATE(paid_at)',false)->orderBy('day')->get()->getResultArray();
            }
        }
        if(current_role()==='officer')unset($stats['Pendapatan'],$stats['Reservasi']);
        return $this->portal('dashboard',['title'=>'Control room','stats'=>$stats,'events'=>$events,'latest'=>$latest,'chart'=>$chart]);
    }
}
