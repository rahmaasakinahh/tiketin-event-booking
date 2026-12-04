<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\{RequestInterface,ResponseInterface};
use Psr\Log\LoggerInterface;
abstract class BaseController extends Controller {
 protected $helpers=['url','form','ticketin'];
 public function initController(RequestInterface $request,ResponseInterface $response,LoggerInterface $logger){parent::initController($request,$response,$logger);date_default_timezone_set('Asia/Jakarta');}
 protected function page(string $name,array $data=[]){return view($name,$data+['title'=>'TIKETIN']);}
 protected function fail(string $message){return redirect()->back()->withInput()->with('error',$message);}
 protected function ok(string $path,string $message){return redirect()->to(site_url($path))->with('success',$message);}
 protected function invalid(){return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());}
 protected function missing(){throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();}
}
