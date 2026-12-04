<?php
namespace App\Controllers\Manage;
use App\Controllers\BaseController;
abstract class Portal extends BaseController {
    protected function event(int $id): array {
        $e=scope_events(db_connect()->table('events'))->where('events.id',$id)->get()->getRowArray();
        if(!$e)$this->missing(); return $e;
    }
    protected function portal(string $view,array $data=[]){return $this->page('manage/'.$view,$data);}
}
