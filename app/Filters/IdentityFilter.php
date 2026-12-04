<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\{RequestInterface,ResponseInterface};
class IdentityFilter implements FilterInterface{
 public function before(RequestInterface $request,$arguments=null){helper(['url','ticketin']);date_default_timezone_set('Asia/Jakarta');if(session('uid')){$u=db_connect()->table('users u')->select('u.*,r.role_name')->join('roles r','r.id=u.role_id')->where('u.id',(int)session('uid'))->get()->getRowArray();if(!$u||$u['status']!=='active'||(int)$u['session_version']!==(int)session('version')){session()->remove(['uid','role','name','version']);session()->regenerate(true);}else{session()->set(['role'=>$u['role_name'],'name'=>$u['name']]);}}(new \App\Services\BookingService())->expireDue();}
 public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){if(session('uid'))$response->setHeader('Cache-Control','no-store, private');}
}
