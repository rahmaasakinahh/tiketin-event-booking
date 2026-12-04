<?php
namespace App\Models;
use CodeIgniter\Model;
class EventModel extends Model{
 protected $table='events';protected $allowedFields=['organizer_id','category_id','event_name','slug','description','poster','event_date','start_time','end_time','venue','address','city','status'];
 public function catalog(){return $this->select('events.*, event_categories.category_name, users.name AS organizer_name, (SELECT MIN(price) FROM ticket_categories t WHERE t.event_id=events.id AND t.status="active") AS min_price, (SELECT COALESCE(SUM(sold_qty),0) FROM ticket_categories t WHERE t.event_id=events.id) AS sold',false)->join('event_categories','event_categories.id=events.category_id')->join('users','users.id=events.organizer_id')->where('events.status','published')->where('events.event_date >=',date('Y-m-d'));}
}
