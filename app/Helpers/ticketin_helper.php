<?php
function rupiah($v):string{return 'Rp'.number_format((float)$v,0,',','.');}
function stamp($v):string{return $v?date('d M Y · H:i',strtotime($v)):'—';}
function daylabel($v):string{return date('d M Y',strtotime($v));}
function poster_url(array $e):string{return base_url($e['poster']?:'assets/posters/01.svg');}
function status_text(string $s):string{return ['pending'=>'Menunggu bayar','paid'=>'Lunas','failed'=>'Gagal','expired'=>'Kedaluwarsa','cancelled'=>'Dibatalkan','refunded'=>'Dikembalikan','draft'=>'Draf','review'=>'Menunggu review','published'=>'Terbit','archived'=>'Arsip','active'=>'Aktif','inactive'=>'Nonaktif','valid'=>'Valid','used'=>'Sudah digunakan','accepted'=>'Check-in berhasil','already_used'=>'Sudah digunakan','invalid'=>'Tidak valid','wrong_event'=>'Acara berbeda','not_paid'=>'Belum lunas'][$s]??$s;}
function available(array $t):int{return max(0,(int)$t['quota']-(int)$t['reserved_qty']-(int)$t['sold_qty']);}
function ticket_open(array $t):bool{return $t['status']==='active'&&$t['sale_start']<=date('Y-m-d H:i:s')&&$t['sale_end']>=date('Y-m-d H:i:s')&&available($t)>0;}
function current_role():string{return (string)session('role');}
function audit(string $action,string $description='',?int $uid=null):void{db_connect()->table('activity_logs')->insert(['user_id'=>$uid??(session('uid')?:null),'activity'=>$action,'description'=>substr($description,0,500),'ip_address'=>is_cli()?'':service('request')->getIPAddress()]);}
function settings():array{return array_column(db_connect()->table('settings')->get()->getResultArray(),'setting_value','setting_key')+['admin_fee'=>'5000','expiry_minutes'=>'15','review_required'=>'1','checkin_early_hours'=>'24'];}
function role_label(string $r):string{return ['admin'=>'Super Admin','organizer'=>'Event Organizer','officer'=>'Ticket Officer','customer'=>'Customer'][$r]??$r;}
function code_id(string $prefix):string{return $prefix.'-'.strtoupper(bin2hex(random_bytes(8)));}
function linkto(string $path=''):string{return site_url($path);}
function scope_events($builder,string $column='events.id'){ $role=current_role(); if($role==='admin')return $builder; if($role==='organizer')return $builder->whereIn($column,static function($q){$q->select('id')->from('events')->where('organizer_id',(int)session('uid'));}); if($role==='officer')return $builder->whereIn($column,static function($q){$q->select('event_id')->from('event_officers')->where('officer_id',(int)session('uid'));});return $builder->where('1=0',null,false); }
function notify_local(string $email,string $subject,string $body):void{try{$dir=WRITEPATH.'outbox';if(!is_dir($dir))mkdir($dir,0700,true);file_put_contents($dir.'/'.bin2hex(random_bytes(12)).'.txt',"To: $email\nSubject: $subject\n\n$body",LOCK_EX);}catch(\Throwable $e){log_message('error','Outbox: '.$e->getMessage());}}
