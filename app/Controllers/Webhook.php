<?php
namespace App\Controllers;
class Webhook extends BaseController{public function payment(){if(strlen($this->request->getBody())>16000)return $this->response->setStatusCode(413);[$http,$result]=(new \App\Services\PaymentService())->callback($this->request->getBody(),$this->request->getHeaderLine('X-Tiketin-Signature'));return $this->response->setStatusCode($http)->setJSON(['ok'=>$http===200,'result'=>$result]);}}
