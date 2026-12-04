<?php
namespace App\Controllers\Manage;
use App\Services\{ReportService,TicketService};
use PhpOffice\PhpSpreadsheet\{Spreadsheet,Writer\Xlsx,Cell\DataType,Cell\Coordinate};
class Reports extends Portal {
    private function filters():array{
        $type=$this->request->getGet('type')??'revenue';$event=$this->request->getGet('event')??'0';$from=$this->request->getGet('from')??'';$to=$this->request->getGet('to')??'';
        if(!is_string($type)||!isset(ReportService::TYPES[$type])||!is_string($event)||!ctype_digit($event)||!is_string($from)||!is_string($to))throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        foreach([$from,$to] as $date){if($date!==''&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)||!checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4))))throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();}
        if($from!==''&&$to!==''&&$from>$to)throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        if((int)$event>0)$this->event((int)$event);
        return ['type'=>$type,'event'=>(int)$event,'from'=>$from,'to'=>$to];
    }
    public function index(){
        $f=$this->filters();$data=(new ReportService())->build(...$f);$events=scope_events(db_connect()->table('events'))->orderBy('event_date')->get()->getResultArray();
        return $this->portal('reports',['title'=>'Reporting','filters'=>$f,'events'=>$events,'types'=>ReportService::TYPES,'report'=>$data]);
    }
    public function pdf(){
        $f=$this->filters();$data=(new ReportService())->build(...$f);
        if($data['overflow']||count($data['rows'])>1000)return $this->response->setStatusCode(422)->setBody('PDF dibatasi 1.000 baris. Persempit filter atau gunakan Excel.');
        $data['period']=$data['dateLabel'].' | '.($f['from']?:'Awal').' — '.($f['to']?:'Tanpa batas');
        $pdf=new \Dompdf\Dompdf(['isRemoteEnabled'=>false]);$pdf->loadHtml(view('pdf/management_report',$data));$pdf->setPaper('A4','landscape');$pdf->render();
        return $this->response->setContentType('application/pdf')->setHeader('Content-Disposition','attachment; filename="tiketin-'.$f['type'].'.pdf"')->setBody($pdf->output());
    }
    public function xlsx(){
        $f=$this->filters();$data=(new ReportService())->build(...$f);
        if($data['overflow'])return $this->response->setStatusCode(422)->setBody('Excel dibatasi 10.000 baris. Persempit filter.');
        $book=new Spreadsheet();$sheet=$book->getActiveSheet();$sheet->setTitle('TIKETIN Report');
        $sheet->setCellValue('A1',$data['heading']);$sheet->setCellValue('A2',$data['dateLabel'].' | '.($f['from']?:'Awal').' — '.($f['to']?:'Tanpa batas'));
        foreach($data['columns'] as $i=>$c)$sheet->setCellValueExplicit(Coordinate::stringFromColumnIndex($i+1).'4',$c,DataType::TYPE_STRING);
        foreach($data['rows'] as $j=>$row)foreach($row as $i=>$v){$cell=Coordinate::stringFromColumnIndex($i+1).($j+5);$isNumeric=in_array($i,$data['numeric'],true);$sheet->setCellValueExplicit($cell,$isNumeric?(int)$v:(string)($v??''),$isNumeric?DataType::TYPE_NUMERIC:DataType::TYPE_STRING);}
        $last=Coordinate::stringFromColumnIndex(count($data['columns']));$sheet->getStyle('A4:'.$last.'4')->applyFromArray(['font'=>['bold'=>true,'color'=>['rgb'=>'B1FF47']],'fill'=>['fillType'=>'solid','startColor'=>['rgb'=>'101512']]]);
        foreach($data['columns'] as $i=>$c){$col=Coordinate::stringFromColumnIndex($i+1);$sheet->getColumnDimension($col)->setWidth(in_array($i,$data['numeric'],true)?22:32);if(in_array($i,$data['numeric'],true)&&count($data['rows']))$sheet->getStyle($col.'5:'.$col.(count($data['rows'])+4))->getNumberFormat()->setFormatCode('#,##0');}
        $sheet->freezePane('A5');$sheet->setAutoFilter('A4:'.$last.(count($data['rows'])+4));
        $tmp=tempnam(WRITEPATH,'report-');if($tmp===false)throw new \RuntimeException('Gagal membuat file laporan.');try{(new Xlsx($book))->save($tmp);$body=file_get_contents($tmp);if($body===false)throw new \RuntimeException('Gagal membaca laporan.');}finally{@unlink($tmp);$book->disconnectWorksheets();}
        return $this->response->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')->setHeader('Content-Disposition','attachment; filename="tiketin-'.$f['type'].'.xlsx"')->setBody($body);
    }
}
