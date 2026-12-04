(() => {
    const start=document.getElementById('camera-start'), stop=document.getElementById('camera-stop'), video=document.getElementById('gate-video'), reader=document.getElementById('qr-reader'), message=document.getElementById('camera-message'), code=document.getElementById('gate-code');
    if(!start || !stop || !video || !reader || !code) return;
    let stream=null, scanner=null, running=false, generation=0;
    const say=text=>message.textContent=text;
    async function close(){running=false;generation++;if(stream){stream.getTracks().forEach(t=>t.stop());stream=null;}video.srcObject=null;video.hidden=true;if(scanner){const old=scanner;scanner=null;try{await old.stop();}catch{}try{old.clear();}catch{}}reader.hidden=true;stop.hidden=true;start.disabled=false;}
    async function found(value){if(!running)return;code.value=value;await close();say('QR terbaca. Tekan Validasi & check-in untuk mencatat kehadiran.');code.focus();}
    async function loadFallback(){if(window.Html5Qrcode)return;await new Promise((resolve,reject)=>{const s=document.createElement('script');s.src='https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js';s.onload=resolve;s.onerror=reject;document.head.appendChild(s);});}
    start.addEventListener('click',async()=>{if(running)return;running=true;const turn=++generation;start.disabled=true;stop.hidden=false;say('Meminta akses kamera…');try{
        if('BarcodeDetector' in window && (await BarcodeDetector.getSupportedFormats()).includes('qr_code')){
            const detector=new BarcodeDetector({formats:['qr_code']});const media=await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}},audio:false});if(!running||turn!==generation){media.getTracks().forEach(t=>t.stop());return;}stream=media;video.srcObject=stream;video.hidden=false;await video.play();say('Arahkan kamera ke QR tiket.');
            const scan=async()=>{if(!running||turn!==generation)return;try{const hits=await detector.detect(video);if(hits.length && running && turn===generation){await found(hits[0].rawValue);return;}}catch{}if(running&&turn===generation)setTimeout(scan,180);};scan();
        }else{await loadFallback();if(!running||turn!==generation)return;reader.hidden=false;scanner=new Html5Qrcode('qr-reader');await scanner.start({facingMode:'environment'},{fps:8,qrbox:{width:200,height:200}},value=>{if(turn===generation)found(value);},()=>{});say('Arahkan kamera ke QR tiket.');}
    }catch{if(turn===generation){await close();say('Kamera tidak tersedia. Periksa izin, HTTPS/localhost, atau koneksi untuk library cadangan. Masukkan kode manual.');}}});
    stop.addEventListener('click',async()=>{await close();say('Kamera dimatikan.');});window.addEventListener('pagehide',()=>{if(stream)stream.getTracks().forEach(t=>t.stop());if(scanner)scanner.stop().catch(()=>{});});
})();
