<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\{RequestInterface,ResponseInterface};
class RoleFilter implements FilterInterface{
 public function before(RequestInterface $request,$arguments=null){helper(['url','ticketin']);if(!session('uid'))return redirect()->to(site_url('login'))->with('error','Masuk terlebih dahulu.');if($arguments&&!in_array(session('role'),$arguments,true))return service('response')->setStatusCode(403)->setBody(view('errors/denied',['title'=>'Akses ditolak']));}
 public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){}
}
