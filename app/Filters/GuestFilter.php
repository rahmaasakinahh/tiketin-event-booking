<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\{RequestInterface,ResponseInterface};
class GuestFilter implements FilterInterface{
 public function before(RequestInterface $request,$arguments=null){helper('url');if(session('uid'))return redirect()->to(site_url(session('role')==='customer'?'customer/dashboard':'manage'));}
 public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){}
}
