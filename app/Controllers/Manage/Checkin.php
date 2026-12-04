<?php
namespace App\Controllers\Manage;
use App\Services\TicketService;
class Checkin extends Portal {
    public function index(){
        $events=scope_events(db_connect()->table('events'))->where('events.status','published')->orderBy('event_date')->get()->getResultArray();
        return $this->portal('checkin',['title'=>'Gate control','events'=>$events,'event'=>null,'history'=>[],'stats'=>[]]);
    }
    public function gate(int $id){
        $e=$this->event($id);$db=db_connect();
        $total=TicketService::query()->where('b.event_id',$id)->where('b.status','paid')->where('t.status !=','cancelled')->countAllResults();
        $used=TicketService::query()->where('b.event_id',$id)->where('b.status','paid')->where('t.status','used')->countAllResults();
        $rejected=$db->table('check_ins')->where('event_id',$id)->where('status !=','accepted')->countAllResults();
        $history=$db->table('check_ins c')->select('c.status,c.checkin_time,u.name AS officer,CASE WHEN b.event_id = c.event_id THEN t.attendee_name ELSE NULL END AS attendee',false)->join('users u','u.id=c.officer_id')->join('e_tickets t','t.id=c.e_ticket_id','left')->join('booking_items i','i.id=t.booking_item_id','left')->join('bookings b','b.id=i.booking_id','left')->where('c.event_id',$id)->orderBy('c.id','DESC')->limit(50)->get()->getResultArray();
        return $this->portal('checkin',['title'=>'Gate control','events'=>[],'event'=>$e,'history'=>$history,'stats'=>['Tiket aktif'=>$total,'Hadir'=>$used,'Belum hadir'=>max(0,$total-$used),'Scan ditolak'=>$rejected],'open'=>$this->isOpen($e)]);
    }
    private function isOpen(array $e):bool{
        $start=strtotime($e['event_date'].' '.$e['start_time']);
        return $e['status']==='published' && time()>=$start-(int)settings()['checkin_early_hours']*3600;
    }
    public function scan(int $id){
        $e=$this->event($id);
        $path='manage/checkin/'.$id;
        if(!$this->isOpen($e))return redirect()->to(site_url($path))->with('error','Gate belum dibuka atau acara tidak terbit.');
        $code=$this->request->getPost('code');
        if(!is_string($code)||!preg_match('/^[A-Za-z0-9_-]{1,128}$/D',trim($code)))return redirect()->to(site_url($path))->with('error','Masukkan kode tiket atau token QR yang valid.');
        try{$result=(new TicketService())->checkin($id,(int)session('uid'),trim($code));}
        catch(\Throwable $ex){log_message('error',$ex->getMessage());return redirect()->to(site_url($path))->with('error','Validasi gagal. Silakan coba kembali.');}
        return redirect()->to(site_url($path))->with('scan_result',$result);
    }
}
