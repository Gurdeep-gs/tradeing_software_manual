

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-175669691-1"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>

@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700&family=Rajdhani:wght@500;600;700&display=swap');


.mjp-dash{
  --bg:#05070a; --grad:linear-gradient(145deg, #000000 0%, #1c1917 60%, #78350f 100%);
  --line:rgba(255,255,255,.16); --muted:#d3d8ee;
  --gold:#ffc94d; --cyan:#4fd8ff; --green:#44e5a9; --pink:#ff7fa8;
  --font-head:'Orbitron',sans-serif; --font-body:'Roboto',sans-serif;
  font-family:var(--font-body); font-weight:600; color:#fff;
  padding:18px 0 26px; background:var(--bg);
}
.mjp-dash h1,.mjp-dash h2,.mjp-dash h3,.mjp-dash h4,.mjp-dash h5,.mjp-dash h6,.mjp-dash p{margin:0;font-family:inherit}
.mjp-dash a{text-decoration:none}
.mjp-dash i.fa-solid,.mjp-dash i.fa,.mjp-dash i.fa-regular{font-style:normal}
.mjp-dash input,.mjp-dash button{font-family:var(--font-body)}


.mjp-panel{
  --ac:var(--gold);
  position:relative;min-width:0;overflow:hidden;border-radius:18px;padding:22px;
  /*background:var(--grad);*/
  border:1px solid var(--line);border-top:3px solid var(--ac);
  box-shadow:0 8px 22px rgba(0,0,0,.45);
}
.mjp-grid-b>.mjp-panel:nth-child(1){--ac:var(--green)}
.mjp-grid-b>.mjp-panel:nth-child(2){--ac:var(--gold)}
.mjp-grid-b>.mjp-panel:nth-child(3){--ac:var(--cyan)}
.mjp-ref{--ac:var(--cyan)}
.nx-y{--ac:var(--gold)}.nx-c{--ac:var(--cyan)}.nx-g{--ac:var(--green)}.nx-r{--ac:var(--pink)}
.c-gold{color:var(--gold)}.c-cyan{color:var(--cyan)}.c-green{color:var(--green)}

.mjp-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:16px;min-width:0}
.mjp-title{font:700 19px/1.3 var(--font-body);color:#fff;letter-spacing:.02em;min-width:0}

/* ---------- chips + buttons ---------- */
.mjp-chip{
  display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:999px;flex-shrink:0;white-space:nowrap;
  font:700 13px/1.3 var(--font-body);color:#3a2a00;background:var(--gold);border:0;
}
.mjp-chip.ok{color:#06402a;background:var(--green)}
.mjp-btn-sm{
  display:inline-block;padding:8px 14px;border-radius:10px;font:700 11px/1.2 var(--font-head);letter-spacing:.06em;
  color:#fff;background:rgba(85,208,245,.18);border:1px solid rgba(85,208,245,.7);transition:.2s;
}
.mjp-btn-sm:hover{color:#fff;background:rgba(85,208,245,.32)}
.mjp-btn-gold{
  display:inline-flex;align-items:center;gap:8px;padding:12px 26px;border-radius:12px;
  font:700 13px/1 var(--font-head);letter-spacing:.06em;color:#3a2a00!important;
  background:linear-gradient(180deg,#ffe07a,#ffbf3d);box-shadow:0 6px 16px rgba(255,191,61,.3);transition:.2s;
}
.mjp-btn-gold:hover{transform:translateY(-1px)}

/* ---------- news + ticker ---------- */
.dashboard_line_news{margin-bottom:12px}
.dashboard_line_news marquee{
  background:rgba(255,204,85,.12);border:1px solid rgba(255,204,85,.5);border-radius:12px;
  padding:8px 4px;color:var(--gold);font-size:16px;font-weight:700;
}
.graph_x{background:#0b0f17;border:1px solid var(--line);border-radius:14px;overflow:hidden;padding:4px 0;margin-bottom:18px}
.tradingview-widget-container,.tradingview-widget-container iframe,.tradingview-widget-container__widget{background:transparent!important}

/* ---------- icon tiles (wallet, quick actions, bottom strip) ---------- */
.t-gold  {--tc:#ffcc55;--tb:rgba(255,204,85,.16);--tl:rgba(255,204,85,.55)}
.t-purple{--tc:#ff7d9d;--tb:rgba(255,125,157,.16);--tl:rgba(255,125,157,.55)}
.t-blue  {--tc:#55d0f5;--tb:rgba(85,208,245,.16);--tl:rgba(85,208,245,.55)}
.t-green {--tc:#4fe0a0;--tb:rgba(79,224,160,.16);--tl:rgba(79,224,160,.55)}
.mjp-ico{
  width:46px;height:46px;flex:0 0 46px;display:grid;place-items:center;border-radius:14px;font-size:19px;
  color:var(--tc);background:var(--tb);border:1px solid var(--tl);
}
.mjp-ico.round{border-radius:50%}

/* ================= UNIFIED STAT CARDS (income + stake/profit/rank in ONE grid) ================= */
.dx-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:20px}
.dx-card{
  --ac:var(--gold);
  display:flex;flex-direction:column;min-width:0;height:100%;padding:20px;border-radius:18px;
  background:var(--grad);
  border:1px solid var(--line);border-left:5px solid var(--ac);
  box-shadow:0 8px 22px rgba(0,0,0,.45);
}
.dx-grid>.dx-card:nth-child(4n+2){--ac:var(--cyan)}
.dx-grid>.dx-card:nth-child(4n+3){--ac:var(--green)}
.dx-grid>.dx-card:nth-child(4n+4){--ac:var(--pink)}
.dx-top{display:flex;align-items:center;gap:12px}
.dx-tile{
  width:46px;height:46px;flex:0 0 46px;display:grid;place-items:center;border-radius:14px;font-size:19px;
  color:var(--ac);background:rgba(255,255,255,.1);border:1px solid var(--ac);
}
.dx-label{font:600 15px/1.25 var(--font-body);color:var(--muted);letter-spacing:.02em;min-width:0;overflow-wrap:anywhere}
.dx-num{
  display:flex;align-items:baseline;gap:8px;margin:16px 0 14px;white-space:nowrap;
  font:700 clamp(24px,2.3vw,32px)/1.1 var(--font-body);color:var(--ac);
}
.dx-num em{font:600 12px/1 var(--font-head);font-style:normal;color:var(--muted);letter-spacing:.06em}
.dx-num.txt{text-transform:uppercase;letter-spacing:.04em;white-space:normal}
.dx-foot{
  margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:8px;padding-top:12px;
  border-top:1px solid var(--line);font:600 14px/1.2 var(--font-body);color:var(--muted);
}
.dx-foot b{color:#fff;font-weight:700}
.dx-tag{padding:2px 10px;border-radius:999px;font:700 11px/1.5 var(--font-body);letter-spacing:.04em}
.dx-tag.on{background:var(--green);color:#06402a}
.dx-tag.off{background:var(--pink);color:#4a0b1c}


.nx-hero{
  display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:20px;padding:24px 26px;
  background:var(--grad);
}
.nx-hero-top{display:none}
.nx-welcome{font:600 27px/1.2 var(--font-body);color:#fff;margin:0}
.nx-welcome span{color:var(--gold)}
.nx-hero-actions{display:flex;gap:12px;flex-wrap:wrap}
.nx-btn{
  display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:12px;
  font:700 12px/1 var(--font-head);letter-spacing:.06em;transition:.2s;
}
.nx-btn.y{background:linear-gradient(180deg,#ffe07a,#ffbf3d);color:#3a2a00}
.nx-btn.c{color:#fff;background:rgba(85,208,245,.2);border:1px solid var(--cyan)}
.nx-btn.o{color:#fff;background:rgba(255,204,85,.18);border:1px solid var(--gold)}
.nx-btn:hover{transform:translateY(-1px)}
.nx-btn.y:hover{color:#3a2a00}.nx-btn.c:hover,.nx-btn.o:hover{color:#fff}


.nx-grid-3{display:grid;grid-template-columns:1.55fr 1fr;gap:18px;margin-bottom:20px}
.nx-cap-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px}
.nx-ctitle{font:700 18px/1.3 var(--font-body);color:#fff}
.nx-ctitle i{margin-right:6px}
.nx-badge{display:inline-block;padding:3px 12px;border-radius:999px;font:700 12px/1.4 var(--font-body);white-space:nowrap}
.nx-badge.g{background:var(--green);color:#06402a}
.nx-bar{height:10px;border-radius:6px;background:var(--inset);overflow:hidden;margin-bottom:12px}
.nx-bar i{display:block;height:100%;min-width:2px;border-radius:6px;background:var(--ac)}
.nx-row{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;font:600 14px/1.3 var(--font-body);color:var(--muted);margin-bottom:14px}
.nx-row b{color:#fff;font-weight:700}
.nx-legs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
.nx-leg{--tc:var(--gold);display:flex;flex-direction:column;align-items:center;gap:6px;padding:16px 8px;border-radius:14px;background:var(--inset);border:1px solid var(--line);text-align:center}
.nx-leg.c{--tc:var(--cyan)}.nx-leg.g{--tc:var(--green)}
.nx-leg span{font:600 11px/1.3 var(--font-head);letter-spacing:.06em;color:var(--tc)}
.nx-leg b{font:700 20px/1.2 var(--font-body);color:#fff}
.nx-total{margin:0}
.nx-unlock-row{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;font:600 17px/1.3 var(--font-body);color:#fff;margin-bottom:12px}
.nx-info{font:600 14px/1.4 var(--font-body);color:var(--muted);margin-top:2px}
.nx-wallet-wrap{margin-bottom:20px}
.nx-wallet-wrap .mjp-wallets{grid-template-columns:repeat(auto-fit,minmax(180px,1fr))}


.mjp-wallets{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.wallet_footer{
  --tc:var(--gold);--tb:rgba(255,204,85,.16);--tl:rgba(255,204,85,.55);
  display:flex;flex-direction:column;align-items:center;text-align:center;gap:8px;padding:18px 12px 14px;
  border-radius:16px;background:var(--inset);border:1px solid var(--line);
}
.mjp-wallets>div:nth-child(3n+2){--tc:var(--cyan);--tb:rgba(85,208,245,.16);--tl:rgba(85,208,245,.55)}
.mjp-wallets>div:nth-child(3n){--tc:var(--green);--tb:rgba(79,224,160,.16);--tl:rgba(79,224,160,.55)}
.wallet_footer .mjp-ico{width:40px;height:40px;flex-basis:40px;font-size:17px;font-family:"Font Awesome 6 Free";font-weight:900}
.mjp-wallets>div .mjp-ico::before{content:"\f555"}
.mjp-wallets>div:nth-child(3n) .mjp-ico::before{content:"\f005"}
.wallet_footer p{font:600 15px/1.2 var(--font-body);color:var(--muted)}
.wallet_footer span{font:700 17px/1.2 var(--font-head);color:#fff}
.wallet_footer .mjp-btn-sm{width:100%;margin-top:4px;text-align:center}


.mjp-grid-b{display:grid;grid-template-columns:2fr 1fr 1fr;gap:18px;margin-bottom:20px}
.recent_data_eraning{overflow-x:auto}
.recent_data_eraning table{
  --bs-table-bg:transparent;--bs-table-color:#fff;--bs-table-hover-bg:rgba(255,255,255,.07);--bs-table-hover-color:#fff;
  width:100%;border-collapse:separate;border-spacing:0;margin:0;color:#fff;counter-reset:tx;
  background:var(--inset);border:1px solid var(--line);border-radius:12px;overflow:hidden;
}
.recent_data_eraning thead th{
  padding:11px 14px;font:600 11px/1.2 var(--font-head);letter-spacing:.08em;color:var(--muted);
  background:rgba(255,255,255,.08);border:0!important;white-space:nowrap;text-align:left;
}
.recent_data_eraning tbody tr{counter-increment:tx}
.recent_data_eraning tbody td{
  padding:12px 14px;font-size:15px;font-weight:600;color:#fff;background:transparent;border:0!important;
  border-bottom:1px solid var(--line)!important;white-space:nowrap;text-align:left;
}
.recent_data_eraning tbody tr:last-child td{border-bottom:0!important}
.recent_data_eraning tbody tr:hover td{background:rgba(255,255,255,.07)}
.recent_data_eraning tbody td:first-child::before{content:counter(tx)}
.recent_data_eraning tbody td:nth-child(2){text-transform:capitalize}
.recent_data_eraning tbody td.amt{color:var(--green);font-weight:700}
.mjp-badge{display:inline-block;padding:2px 10px;border-radius:999px;font:700 12px/1.5 var(--font-body);color:#06402a;background:var(--green)}
.recent_data_eraning tbody:empty::after{content:"No recent earnings yet";display:block;padding:26px;color:var(--muted)}


.mjp-upgrade{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;background:var(--grad)}
.mjp-upgrade .trophy{font-size:52px;color:var(--gold);margin-bottom:12px}
.mjp-upgrade h3{font:700 15px/1.3 var(--font-head);letter-spacing:.05em;margin-bottom:8px}
.mjp-upgrade p{font-size:16px;color:var(--muted);line-height:1.5;margin-bottom:18px}
.mjp-actions{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.mjp-action{
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;min-height:92px;padding:12px 4px;
  border-radius:14px;text-align:center;color:#fff;font:600 10px/1.3 var(--font-head);letter-spacing:.04em;
  background:var(--tb);border:1px solid var(--tl);transition:.2s;
}
.mjp-action i{font-size:22px;color:var(--tc)}
.mjp-action:hover{color:#fff;transform:translateY(-2px)}


.mjp-ref{display:block;margin-bottom:20px}
.wallet_input{display:flex;gap:8px}
.wallet_input input{
  flex:1;min-width:0;height:46px;padding:0 14px;font-size:15px;font-weight:600;color:#fff;margin:0;
  background:var(--inset)!important;border:1px solid rgba(85,208,245,.5);border-radius:12px;outline:0;
}
.wallet_input input:focus{border-color:var(--cyan)}
button.copy_button{width:50px;border:0;border-radius:12px;color:#3a2a00;background:linear-gradient(180deg,#ffe07a,#ffbf3d)}


.mjp-bottom{
  display:grid;grid-template-columns:repeat(4,1fr);margin-bottom:16px;padding:6px 0;border-radius:18px;
  background:var(--grad);border:1px solid var(--line);
  box-shadow:0 8px 22px rgba(0,0,0,.45);
}
.mjp-strip-item{display:flex;align-items:center;gap:14px;padding:14px 20px;border-right:1px solid var(--line);min-width:0}
.mjp-strip-item:last-child{border-right:0}
.mjp-strip-item small{display:block;font:600 14px/1.2 var(--font-body);color:var(--muted);margin-bottom:2px}
.mjp-strip-item b{display:block;font:700 18px/1.2 var(--font-body);color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}


.copyright-box{text-align:center}
.copyright-box h6{color:var(--muted)!important;font-size:14px;font-weight:600}
.popup{
  width:100%;max-width:500px;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);
  background:var(--grad);padding:20px;border:1px solid var(--gold);box-shadow:0 20px 60px rgba(0,0,0,.6);z-index:999;border-radius:18px;
}
.popup-content img{width:100%}.popup-content{text-align:center}
.close{color:#ddd;float:right;font-size:28px;font-weight:bold;cursor:pointer}.close:hover{color:var(--gold)}


@media (max-width:1199px){
  .dx-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .mjp-grid-b{grid-template-columns:1fr 1fr}
  .mjp-grid-b>:first-child{grid-column:1/-1}
}
@media (max-width:991px){
  .nx-grid-3{grid-template-columns:1fr}
  .mjp-bottom{grid-template-columns:repeat(2,1fr)}
  .mjp-bottom .mjp-strip-item:nth-child(2){border-right:0}
  .mjp-bottom .mjp-strip-item:nth-child(-n+2){border-bottom:1px solid var(--line)}
}
@media (max-width:767px){
  .mjp-grid-b{grid-template-columns:1fr}
  .nx-hero{padding:20px}.nx-welcome{font-size:22px}
  .nx-hero-actions{width:100%}
  .nx-btn{flex:1;justify-content:center;padding:11px 10px;font-size:11px}
}
@media (max-width:575px){
  .mjp-panel{padding:16px;border-radius:16px}
  .dx-grid{gap:12px}
  .dx-card{padding:14px;border-radius:14px}
  .dx-tile{width:38px;height:38px;flex-basis:38px;font-size:16px}
  .dx-label{font-size:13px}
  .dx-num{font-size:22px}
  .dx-num em{display:none}
  .dx-foot{font-size:12px}
  .mjp-wallets{grid-template-columns:repeat(2,1fr)}
  .nx-legs{grid-template-columns:1fr}
  .recent_data_eraning table{min-width:460px}
}
@media (max-width:400px){ .dx-grid{grid-template-columns:1fr} }


/* =====================================================================
   ALIGNMENT FIX (layout only - no colors, fonts or backend changed)
   Placed last so it overrides the earlier layout rules.
   ===================================================================== */

/* Bottom section: Spin (left, tall) | Upgrade + Quick Actions (right) | Transactions (full width) */
.mjp-grid-b{
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:18px;
  align-items:stretch;
}
.mjp-grid-b > .spin-panel{grid-column:1;grid-row:1 / span 2;display:flex;min-width:0}
.mjp-grid-b > .spin-panel.spin-upgrade .spin-card{max-width:none;flex:1}
.mjp-grid-b > .mjp-upgrade{grid-column:2;grid-row:1}
.mjp-grid-b > .mjp-quick{grid-column:2;grid-row:2}
.mjp-grid-b > .recent_earning{grid-column:1 / -1;grid-row:3}

/* Legs volume: only 2 boxes, so use 2 equal columns */
.nx-legs{grid-template-columns:repeat(2,minmax(0,1fr))}

/* Stat card numbers: never overflow the card */
.dx-num{flex-wrap:wrap;row-gap:4px}

/* Tablet + mobile: single column, sensible order */
@media (max-width:991px){
  .mjp-grid-b{grid-template-columns:minmax(0,1fr)}
  .mjp-grid-b > .spin-panel,
  .mjp-grid-b > .mjp-upgrade,
  .mjp-grid-b > .mjp-quick,
  .mjp-grid-b > .recent_earning{grid-column:1;grid-row:auto}
  .mjp-grid-b > .spin-panel{order:1}
  .mjp-grid-b > .mjp-upgrade{order:2}
  .mjp-grid-b > .mjp-quick{order:3}
  .mjp-grid-b > .recent_earning{order:4}
}



.popup-title {
    color: #FFD700;
    font-size: 24px;
    font-weight: 700;
    text-align: center;
}

.popup-description {
    color: #FFFFFF;
    font-size: 17px;
    font-weight: 500;
    text-align: center;
}

.popup-content .close {
    color: #FFFFFF;
    font-size: 25px;
    font-weight: bold;
    cursor: pointer;
}
</style>
<?php
   $plan_type=$this->session->userdata('reg_plan'); 
   $user_id=$this->session->userdata('user_id');
   $profile=$this->profile->profile_info($user_id);
   
   $active_status = $profile->active_status;
   
   $sponsor = $this->profile->profile_info($profile->u_sponsor);
   $sponsor_username = $sponsor->username;
   $plan = $this->conn->runQuery("*",'plan',"1=1");
   $website_settings = $this->conn->plan_setting("dashboard"); 
   $currency = $this->conn->company_info('currency');
   
   
   $incomes=$this->conn->runQuery("*",'wallet_types',"wallet_type='income' and  status='1' and $plan_type='1'");
  
   
   $wallets=$this->conn->runQuery("*",'wallet_types',"wallet_type IN ('wallet') and  status='1'  and $plan_type='1'");

  
   $w_balance=$this->conn->runQuery('*','user_wallets',"u_code='$user_id'");
   $wallet_balance=$w_balance ? $w_balance[0]:array();
   $latest_earnings=$this->conn->runQuery('*','transaction',"u_code='$user_id' and tx_type='income' order by id desc LIMIT 5");

   $my_package=$this->business->package($user_id);

   if($currency=='Rs'){
   
    $fas="fa fa-inr";
   
   }elseif($currency=='$'){
      $fas="fa fa-dollar"; 
   }
   
   
      $ttl_direct = COUNT($this->team->directs($user_id));
     $active_direct = COUNT($this->team->my_actives($user_id));
 
    

   ?>	
<div class="section_one mjp-dash">
<div class="container-fluid">
   <?php 
      $get_alert=$this->conn->runQuery('*','notice_board',"type='popup' and status='1' order by id desc");
      if($get_alert){
      ?>
<div id="customPopup" class="popup">
    <div class="popup-content">

        <h6 class="close" id="closePopupBtn">&times;</h6>

        <h4 class="popup-title">
            <?= $get_alert[0]->title; ?>
        </h4>
        
       <?php if (!empty($get_alert[0]->img_path)) { ?>
    <img src="<?= $get_alert[0]->img_path; ?>" 
         class="popup_image" 
         alt="Alert Image">
<?php } ?>

        <p class="popup-description">
            <?= $get_alert[0]->description; ?>
        </p>

    </div>
</div>
   <?php } ?>
   <div class="row">
      <?php 
         $success['param']='success';
         $success['alert_class']='alert-success';
         $success['type']='success';
         $this->show->show_alert($success);
         ?>
      <?php 
         $erroralert['param']='error';
         $erroralert['alert_class']='alert-danger';
         $erroralert['type']='error';
         $this->show->show_alert($erroralert);
         ?>
   </div>
   

   <div class="row">
      <?php
         $panel_pa=$this->conn->company_info('panel_directory');
            $this->load->view($panel_pa.'/pages/dashboard/alert');
          ?>  
      <div class="col-lg-12 col-md-12 col-sm-12">
         <div class="dashboard_line_news">
            <?php
               $get_alert_mar=$this->conn->runQuery('*','notice_board',"type='marquee' and status='1' order by id desc");
               if($get_alert_mar){
               ?>
            <marquee behavior="scroll" direction="left" scrollamount="5" class=""><?= $get_alert_mar[0]->description;?></marquee>
            <?php
               }else{?>
            <marquee behavior="scroll" direction="left" scrollamount="5" class=""><?= $this->conn->company_info('news');?></marquee>
            <?php } ?>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-12">
         <div class="graph_x">
            
            <div class="tradingview-widget-container">
               <div class="tradingview-widget-container__widget"></div>
               <script type="text/javascript"
                  src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js"
                  async>
                  {
                    "symbols": [
                      {
                        "proName": "FOREXCOM:SPXUSD",
                        "title": "S&P 500"
                      },
                      {
                        "proName": "FOREXCOM:NSXUSD",
                        "title": "US 100"
                      },
                      {
                        "proName": "FX_IDC:EURUSD",
                        "title": "EUR/USD"
                      },
                      {
                        "proName": "BITSTAMP:BTCUSD",
                        "title": "Bitcoin"
                      },
                      {
                        "proName": "BITSTAMP:ETHUSD",
                        "title": "Ethereum"
                      },
                      {
                        "proName": "GATEIO:GOLDUSDT",
                        "title": "Gold"
                      }
                    ],
                    "showSymbolLogo": true,
                    "isTransparent": true,
                    "displayMode": "adaptive",
                    "colorTheme": "dark",
                    "locale": "en"
                  }
               </script>
            </div>
            
         </div>
      </div>
   </div>
   
      <?php
      $colors = [
          
          '#ffc107', 
          
      ];
      ?>

   

<?php
  
   $ttl = array();
   $i = 0;
   $income_rows = array();
   $today_total = 0;

   foreach($incomes as $income){

       $slug   = $income->wallet_column;
       $source = $income->slug;

       $today_income_all = $this->conn->runQuery(
           'SUM(amount) as today',
           'transaction',
           "u_code='$user_id' and source='$source' and tx_type='income' and date(date)=DATE(NOW())"
       )[0]->today;

       $bgColor = $colors[$i % count($colors)];
       $i++;

    //   $bal   = round(!empty($wallet_balance) && isset($wallet_balance->$slug) ? $wallet_balance->$slug : 0, 2);
   $bal = !empty($wallet_balance) && isset($wallet_balance->$slug) ? $wallet_balance->$slug : 0;
       $today = !empty($today_income_all) ? $today_income_all : 0;
       $ttl[] = $bal;
       $today_total += $today;
       $income_rows[] = array('name'=>$income->name, 'balance'=>$bal, 'today'=>$today);
   }
   $total_income = array_sum($ttl);

 $legBusiness = $this->business->leg_business($user_id);
   $main_leg  = (float)$legBusiness['main_leg_business'];
  
   $other_leg =(float)$legBusiness['other_leg_business'];
   $team_vol  = $main_leg  + $other_leg;

   // Liquid balance = first normal wallet
   $liquid_bal = 0;
   if(!empty($wallets)){
       $lw = $wallets[0]->wallet_column;
       if(!empty($wallet_balance) && isset($wallet_balance->$lw)){ $liquid_bal = round($wallet_balance->$lw, 2); }
   }

   $pkg         = (float)$my_package;
   $rank_label  = $this->conn->runQuery('rank','rank',"rank_type='rank' and u_code = '$user_id' ORDER BY id DESC LIMIT 1")[0]->rank ?? 'Fresher' ;

   // 2X earning cap
   $earn_cap    = $pkg * 2;
   $earn_pct    = $earn_cap > 0 ? min(100, round($total_income / $earn_cap * 100, 1)) : 0;
   $earn_remain = max(0, $earn_cap - $total_income);

   // weekly working cap (set $weekly_claimed in your controller to feed this)
   $week_claimed = isset($weekly_claimed) ? (float)$weekly_claimed : 0;
   $week_pct     = $pkg > 0 ? min(100, round($week_claimed / $pkg * 100, 1)) : 0;
   $week_room    = max(0, $pkg - $week_claimed);

 $direct_volume  =  $this->team->team_direct_business($user_id);
   $direct_vol_val = isset($direct_volume) ? (float)$direct_volume : 0;
   $withdrawn_val  = isset($total_withdrawn) ? (float)$total_withdrawn : 0;
   $unlock_target  = '0';//$this->conn->runQuery('direct_level_achive','plan','1=1')[0]->direct_level_achive;
   // FIX: guard against division by zero when unlock target is 0
   $unlock_pct     = ((float)$unlock_target > 0) ? min(100, round($direct_vol_val / $unlock_target * 100, 1)) : 0;
   $levels_open    = max(1, min(15, (int)floor($unlock_pct / 100 * 15)));
   
   
   $myactdirect = $this->team->active_pkg_user($user_id);

  
     
?>

   <div class="mjp-panel nx-hero nx-y">
      <div class="nx-hero-left">
         <h2 class="nx-welcome">Welcome back, <span><?= $profile->username; ?>
         </span>
         
         <?php 
         if($myactdirect >= 5){ ?>
         <span class="btn btn-success"> Booster</span>
         <?php } ?></h2>
      </div>
      <div class="nx-hero-actions">
         <a class="nx-btn y" href="<?= $panel_path.'fund/deposit_request';?>"><i class="fa-solid fa-qrcode"></i> Deposit</a>
         <a class="nx-btn c" href="<?= $panel_path.'invest/trade';?>"><i class="fa-solid fa-bolt"></i> Trade</a>
         <a class="nx-btn o" href="<?= $panel_path.'invest/investment';?>"><i class="fa-solid fa-microchip"></i> Stake</a>
      </div>
   </div>

   <?php
      $dx_icons = array('fa-wallet','fa-sack-dollar','fa-arrow-trend-up','fa-gift','fa-coins','fa-piggy-bank');
      $dx_k = 0;
   ?>
   <div class="dx-grid">

      <?php if(!empty($income_rows)){ foreach($income_rows as $row){ ?>
      <div class="dx-card">
         <div class="dx-top">
            <span class="dx-tile"><i class="fa-solid <?= $dx_icons[$dx_k++ % count($dx_icons)]; ?>"></i></span>
            <span class="dx-label"><?= $row['name']; ?></span>
         </div>
         <div class="dx-num">$ <?= number_format($row['balance'] , 3); ?> <em>USDT</em></div>
         <div class="dx-foot"><span>Today income</span><b>$ <?= number_format($row['today'], 3); ?></b></div>
      </div>
      <?php } } ?>

      <div class="dx-card">
         <div class="dx-top">
            <span class="dx-tile"><i class="fa-solid fa-microchip"></i></span>
            <span class="dx-label">Active stake</span>
         </div>
         <div class="dx-num">$<?= number_format($pkg,2); ?> <em>USDT</em></div>
         <div class="dx-foot"><span>Node</span><span class="dx-tag <?= $active_status==1 ? 'on' : 'off'; ?>"><?= $active_status==1 ? 'ACTIVE' : 'INACTIVE'; ?></span></div>
      </div>

      <div class="dx-card">
         <div class="dx-top">
            <span class="dx-tile"><i class="fa-solid fa-chart-line"></i></span>
            <span class="dx-label">Total profit</span>
         </div>
         <div class="dx-num">$<?= number_format($total_income,2); ?> <em>USDT</em></div>
         <div class="dx-foot"><span>Today income</span><b>$<?= number_format($today_total,2); ?></b></div>
      </div>

      <div class="dx-card">
         <div class="dx-top">
            <span class="dx-tile"><i class="fa-solid fa-crown"></i></span>
            <span class="dx-label">Rank &amp; apex</span>
         </div>
         <div class="dx-num txt"><?= $rank_label; ?></div>
         <div class="dx-foot"><span>Team volume</span><b>$<?= number_format($team_vol,2); ?></b></div>
      </div>

   </div>

   <div class="nx-grid-3">
      <div class="mjp-panel nx-r">
         <div class="nx-cap-head">
            <div class="nx-ctitle white"><i class="fa-solid fa-sitemap c-gold"></i> Legs Volume</div>
            <span class="mjp-chip">Leadership Matrix</span>
         </div>
         <div class="nx-legs">
            <div class="nx-leg y"><span>Main Leg </span><b>$<?= number_format($main_leg,2); ?></b></div>
        
            <div class="nx-leg g"><span>Other Legs </span><b>$<?= number_format($other_leg,2); ?></b></div>
         </div>
         <div class="nx-row nx-total"><span>Cumulative Total Team Turnover:</span><b>$<?= number_format($team_vol,2); ?> USDT</b></div>
      </div>

      <div class="mjp-panel nx-g">
         <div class="nx-cap-head">
            <div class="nx-ctitle"><i class="fa-solid fa-layer-group"></i> 20-Level Direct Unlock</div>
            <span class="nx-badge g"><?= $levels_open; ?>/20 Open</span>
         </div>
         <div class="nx-unlock-row"><span>Direct Vol: <b>$<?= number_format($direct_vol_val,2); ?></b></span><span>Unlock: <b>$<?= number_format($unlock_target,2); ?></b></span></div>
         <div class="nx-bar"><i style="width:<?= $unlock_pct; ?>%"></i></div>
<?php

$nonworkingIncome = $this->conn->runQuery(
    'SUM(amount) as amt',
    'transaction',
    "source = 'trade_bonus' AND u_code = '$user_id' AND tx_type = 'income'"
)[0]->amt ?? 0;

$workingIncome = $this->conn->runQuery(
    'SUM(amount) as amt',
    'transaction',
    "source != 'trade_bonus' AND u_code = '$user_id' AND tx_type = 'income'"
)[0]->amt ?? 0;

$nonWorkingLimit = $my_package * 2;
$WorkingLimit = $my_package * 4;

// Calculate percentage
$nonWorkingPer = ($nonWorkingLimit > 0)
    ? min(100, ($nonworkingIncome / $nonWorkingLimit) * 100)
    : 0;

$workingPer = ($WorkingLimit > 0)
    ? min(100, ($workingIncome / $WorkingLimit) * 100)
    : 0;

// Remaining income
$nonWorkingRemaining = max(0, $nonWorkingLimit - $nonworkingIncome);
$workingRemaining = max(0, $WorkingLimit - $workingIncome);

?>

<div class="nx-unlock-row">
    <span>
        Nonworking Income:
        <b><?= number_format($nonworkingIncome, 2); ?> /
            <?= number_format($nonWorkingLimit, 2); ?></b>
    </span>
</div>

<div class="nx-bar">
    <i style="width:<?= $nonWorkingPer; ?>%"></i>
</div>

<div class="nx-unlock-row">
    <span>
        Working Income:
        <b><?= number_format($workingIncome, 2); ?> /
            <?= number_format($WorkingLimit, 2); ?></b>
    </span>
</div>

<div class="nx-bar">
    <i style="width:<?= $workingPer; ?>%"></i>
</div>
         <!--<div class="nx-info"><i class="fa-solid fa-circle-info c-cyan"></i> Reach <b class="c-gold">$<?= number_format($unlock_target); ?> Directs</b> to unlock all 20 Generations!</div>-->
      </div>
   </div>


   <div class="nx-wallet-wrap">
      <div class="mjp-panel">
         <div class="mjp-head">
            <div class="mjp-title">Wallet Balance</div>
            <span class="mjp-chip ok"><i class="fa-solid fa-shield-halved"></i> 100% Secure</span>
         </div>
         <div class="mjp-wallets">
               <?php
                  foreach($wallets as $section){ 
                  $slug =  $section->wallet_column;   
                  if($slug=="c1" || $slug=="c2" ){
                      $cuus=$currency;
                  }else{
                      $cuus=$currency;
                  }
                  ?>
               <div class="wallet_footer">
                  <div class="mjp-ico"></div>
                  <p><?= $section->name;?></p>
                  <span><?= $cuus;?> <?= round(!empty($wallet_balance) && isset($wallet_balance->$slug) ? $wallet_balance->$slug:0,2); ?></span>
                  <a class="mjp-btn-sm" href="<?= $panel_path.'fund/fund-transfer';?>">Transfer</a>
               </div>
               <?php
                  } 
                  ?>
         </div>
      </div>

   </div>

   <div class="mjp-grid-b">

  
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$prizes = $this->order->get_prizes(true);
$wheelPrizes = [];
foreach ($prizes as $p) {
    

    $wheelPrizes[] = [
        'id'    => (int) $p->id,
        'name'  => (string) $p->prize_name,
        'type'  => (string) $p->prize_type,
        'amount'=> (float) $p->amount,
        'image' => !empty($p->image) ? base_url($p->image) : null
    ];
}
?>

<style>
.spin-panel.spin-upgrade{--gold:#ffd66b;--gold2:#d99a2e;--ink:#080b13;--muted:#aeb8ce;box-sizing:border-box;color:#f8f7fb;font-family:Inter,system-ui,-apple-system,Segoe UI,Arial,sans-serif}
.spin-panel.spin-upgrade *{box-sizing:border-box}
.spin-panel.spin-upgrade .spin-card{position:relative;isolation:isolate;overflow:hidden;width:100%;max-width:590px;margin:0 auto;padding:clamp(20px,4vw,32px);text-align:center;border:1px solid #ffd66b55;border-radius:28px;background:radial-gradient(ellipse at 50% 0%,#263b68 0,transparent 42%),radial-gradient(ellipse at 0 100%,#39214b 0,transparent 38%),linear-gradient(145deg,#121a2b,#080b13 70%);box-shadow:0 22px 60px #0008,inset 0 1px #ffffff12}
.spin-panel.spin-upgrade .spin-card:before{content:"";position:absolute;inset:0;z-index:-1;pointer-events:none;opacity:.13;background-image:radial-gradient(#fff 1px,transparent 1px);background-size:24px 24px}
.spin-panel.spin-upgrade .spin-badge{display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border:1px solid #ffd66b55;border-radius:99px;background:#ffd66b0d;color:var(--gold);font-size:10px;font-weight:850;letter-spacing:2px}
.spin-panel.spin-upgrade .spin-top h1{margin:16px 0 6px;font-size:clamp(34px,8vw,52px);font-weight:950;font-style:italic;line-height:1.05;letter-spacing:1px;color:#fff9e8;text-shadow:0 3px 0 #79511e,0 8px 28px #ffd66b28}
.spin-panel.spin-upgrade .spin-top h1 span{color:var(--gold)}
.spin-panel.spin-upgrade .spin-top p{margin:0;color:var(--muted);font-size:13px;letter-spacing:.3px}
.spin-panel.spin-upgrade .wheel-scene{position:relative;width:min(100%,390px);margin:25px auto 22px;padding:8px 8px 23px}
.spin-panel.spin-upgrade .wheel-glow{position:absolute;inset:8% 10% 15%;border-radius:50%;background:#467eff30;filter:blur(30px)}
.spin-panel.spin-upgrade .wheel-platform{position:absolute;left:16%;right:16%;bottom:13px;height:20px;border-radius:50%;background:#03050b;box-shadow:0 9px 0 #27334c,0 14px 24px #000b}
.spin-panel.spin-upgrade .wheel-wrap{position:relative;z-index:1;width:100%;aspect-ratio:1;filter:drop-shadow(0 13px 13px #0009)}
.spin-panel.spin-upgrade #wheel{position:absolute;inset:3%;overflow:hidden;border:8px solid #f9d875;outline:3px solid #81571e;border-radius:50%;box-shadow:inset 0 0 0 3px #fff2bd,inset 0 0 22px #0009,0 0 0 5px #dba23a,0 0 26px #efbd5b30;transition:transform 5.2s cubic-bezier(.12,.75,.12,1);transform:rotate(0deg);background:#222b45}
.spin-panel.spin-upgrade .wheel-label{position:absolute;top:50%;left:50%;width:29%;margin-left:-14.5%;margin-top:-12px;color:#fff;font-size:clamp(8px,2.2vw,11px);font-weight:850;line-height:1.15;text-align:center;text-shadow:0 1px 4px #000;overflow-wrap:anywhere;pointer-events:none}
.spin-panel.spin-upgrade .wheel-label img{display:block;width:clamp(18px,5vw,27px);height:clamp(18px,5vw,27px);object-fit:contain;margin:0 auto 3px}
.spin-panel.spin-upgrade .pointer{position:absolute;z-index:5;top:-4px;left:50%;transform:translateX(-50%);width:42px;height:52px;filter:drop-shadow(0 4px 4px #000a);pointer-events:none}
.spin-panel.spin-upgrade .pointer span{display:block;width:36px;height:48px;background:linear-gradient(90deg,#a66a18,#fff1ad 45%,#d49b37);clip-path:polygon(0 0,100% 0,50% 100%)}
.spin-panel.spin-upgrade .wheel-center{position:absolute;z-index:3;left:50%;top:50%;transform:translate(-50%,-50%);width:23%;aspect-ratio:1;border:4px solid #fff0a7;border-radius:50%;display:flex;flex-direction:column;justify-content:center;align-items:center;background:radial-gradient(circle at 30% 20%,#63708d,#17233d 65%,#080e1b);box-shadow:0 0 0 3px #9c6b25,0 5px 12px #000b;color:#ffe8a1;line-height:1.15;pointer-events:none}
.spin-panel.spin-upgrade .wheel-center span{font-size:clamp(7px,1.8vw,10px);letter-spacing:1px}.spin-panel.spin-upgrade .wheel-center b{font-size:clamp(10px,3vw,17px)}
.spin-panel.spin-upgrade #spinBtn{width:min(100%,290px);min-height:57px;display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 auto;padding:0 21px;border:1px solid #fff0ae;border-radius:15px;background:linear-gradient(180deg,#ffeda8,#e8b94e 52%,#bd8128);color:#251708;font-size:14px;font-weight:950;letter-spacing:1.4px;cursor:pointer;box-shadow:0 6px 0 #75491b,0 12px 25px #e6b34726;transition:transform .2s,filter .2s}
.spin-panel.spin-upgrade #spinBtn:hover:not(:disabled){filter:brightness(1.08);transform:translateY(-2px)}.spin-panel.spin-upgrade #spinBtn:active:not(:disabled){transform:translateY(2px);box-shadow:0 3px 0 #75491b}.spin-panel.spin-upgrade #spinBtn:disabled{opacity:.55;cursor:not-allowed}
.spin-panel.spin-upgrade #result{min-height:32px;margin-top:17px;color:var(--gold);font-size:14px;font-weight:750;line-height:1.5}.spin-panel.spin-upgrade #result.error{color:#ff9999}.spin-panel.spin-upgrade #result.success{color:#64f0b3}
.spin-panel.spin-upgrade .prize-panel{position:relative;margin-top:18px;padding:19px 16px;text-align:left;border:1px solid #ffffff15;border-radius:19px;background:linear-gradient(145deg,#ffffff0b,#ffffff03)}
.spin-panel.spin-upgrade .prize-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}.spin-panel.spin-upgrade .section-kicker{color:#d6b768;font-size:9px;font-weight:850;letter-spacing:1.5px}.spin-panel.spin-upgrade .prize-heading h3{margin:5px 0 0;color:#fff;font-size:19px}.spin-panel.spin-upgrade .gift-icon{font-size:27px}
.spin-panel.spin-upgrade .prize-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.spin-panel.spin-upgrade .prize-item{min-width:0;min-height:78px;display:flex;align-items:center;gap:10px;padding:11px;border:1px solid #ffffff12;border-radius:13px;background:#0b1223b8}
.spin-panel.spin-upgrade .prize-image{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;overflow:hidden;border-radius:11px;background:linear-gradient(145deg,#334261,#18233b);font-size:23px}.spin-panel.spin-upgrade .prize-image img{width:100%;height:100%;object-fit:contain}.spin-panel.spin-upgrade .prize-name{color:#f4f6ff;font-size:12px;font-weight:750;line-height:1.4;overflow-wrap:anywhere}.spin-panel.spin-upgrade .prize-type{display:block;margin-top:5px;color:#a5b2cc;font-size:9px;text-transform:uppercase;letter-spacing:.5px}
.spin-panel.spin-upgrade .spin-footer{display:flex;justify-content:center;flex-wrap:wrap;gap:12px;margin-top:22px;color:#8996b0;font-size:9px;letter-spacing:.7px}
@media(max-width:420px){.spin-panel.spin-upgrade .prize-grid{grid-template-columns:1fr}.spin-panel.spin-upgrade .prize-item{min-height:68px}.spin-panel.spin-upgrade .spin-card{border-radius:21px}}
@media(prefers-reduced-motion:reduce){.spin-panel.spin-upgrade #wheel,.spin-panel.spin-upgrade #spinBtn{transition:none}}
</style>

<div class="spin-panel spin-upgrade">
  <div class="spin-card">
    <div class="spin-top">
      <span class="spin-badge">✦ PREMIUM REWARDS</span>
      <h1>SPIN <span>&amp;</span> WIN</h1>
      <p>One spin. Endless possibilities.</p>
    </div>

    <div class="wheel-scene">
      <div class="wheel-glow"></div><div class="wheel-platform"></div>
      <div class="wheel-wrap">
        <div class="pointer"><span></span></div>
        <div id="wheel">
          <div class="wheel-center"><span>LUCKY</span><b>SPIN</b></div>
        </div>
      </div>
    </div>

    <div class="spin-action">
      <button type="button" id="spinBtn" onclick="spinWheel()">
        <span aria-hidden="true">✦</span><span id="spinBtnText">SPIN NOW</span><span aria-hidden="true">➜</span>
      </button>
      <div id="result" role="status" aria-live="polite"></div>
    </div>

    <div class="prize-panel">
      <div class="prize-heading">
        <div><span class="section-kicker">EXPLORE THE REWARDS</span><h3>Available Prizes</h3></div>
        <span class="gift-icon" aria-hidden="true">🎁</span>
      </div>
      <div class="prize-grid" id="prizeList"></div>
    </div>
    <div class="spin-footer"><span>✦ FAIR PLAY</span><span>✦ EXCITING REWARDS</span><span>✦ GOOD LUCK</span></div>
  </div>
</div>

<script>
(function () {
  'use strict';

  // Existing CodeIgniter 3 variables/routes are retained.
  const prizes = <?= json_encode(
      array_values($wheelPrizes ?? []),
      JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
  ) ?>;
  const playUrl = <?= json_encode(site_url('user/Orders/play'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

  const wheel = document.getElementById('wheel');
  const btn = document.getElementById('spinBtn');
  const btnText = document.getElementById('spinBtnText');
  const result = document.getElementById('result');
  const list = document.getElementById('prizeList');

  if (!wheel || !btn || !result || !list) return;

  let rotation = 0;
  let spinning = false;
  let hasSpunThisPage = false;
  const colors = ['#e94e77','#5846a8','#218c9e','#d99a29','#36966b','#b74dba','#5264c9','#bd623b'];
  const emojis = {cash:'💰',physical:'🎁',custom:'🏆'};

  function prizeId(prize) { return Number(prize.id); }
  function showMessage(message, type) {
    result.textContent = message;
    result.className = type || '';
  }

  function setupWheel() {
  
    wheel.querySelectorAll('.wheel-label').forEach(function (node) { node.remove(); });
    list.replaceChildren();

    if (!Array.isArray(prizes) || prizes.length === 0) {
      wheel.style.background = '#282e49';
      btn.disabled = true;
      showMessage('No prizes are available right now.', 'error');
      return;
    }

    const step = 360 / prizes.length;
    const stops = prizes.map(function (_, i) {
      return colors[i % colors.length] + ' ' + (i * step) + 'deg ' + ((i + 1) * step) + 'deg';
    });
    wheel.style.background = 'conic-gradient(from 0deg, ' + stops.join(',') + ')';

   
    const radius = wheel.clientWidth * 0.32;
    prizes.forEach(function (prize, i) {
      const angle = i * step + step / 2;
      const label = document.createElement('div');
      label.className = 'wheel-label';
      label.style.transform = 'rotate(' + angle + 'deg) translateY(-' + radius + 'px) rotate(' + (-angle) + 'deg)';

      if (prize.image) {
        const img = document.createElement('img');
        img.src = prize.image;
        img.alt = '';
        img.onerror = function () { img.remove(); };
        label.appendChild(img);
      }
      const labelText = document.createElement('span');
      labelText.textContent = String(prize.name || 'Prize').length > 17
        ? String(prize.name).slice(0, 15) + '…'
        : String(prize.name || 'Prize');
      label.appendChild(labelText);
      wheel.appendChild(label);

      const item = document.createElement('div');
      item.className = 'prize-item';
      const imageBox = document.createElement('div');
      imageBox.className = 'prize-image';

      if (prize.image) {
        const img = document.createElement('img');
        img.src = prize.image;
        img.alt = String(prize.name || 'Prize');
        img.onerror = function () { imageBox.textContent = emojis[prize.type] || '🎁'; };
        imageBox.appendChild(img);
      } else {
        imageBox.textContent = emojis[prize.type] || '🎁';
      }

      const info = document.createElement('div');
      const nameBox = document.createElement('div');
      nameBox.className = 'prize-name';
      nameBox.textContent = String(prize.name || 'Prize');
      const typeBox = document.createElement('span');
      typeBox.className = 'prize-type';
      typeBox.textContent = prize.type === 'cash' ? 'Cash reward'
        : (prize.type === 'physical' ? 'Physical prize' : 'Special reward');
      info.append(nameBox, typeBox);
      item.append(imageBox, info);
      list.appendChild(item);
    });
  }

  function csrfFields() {

    const tokenName = <?= json_encode($this->security->get_csrf_token_name()) ?>;
    const tokenValue = <?= json_encode($this->security->get_csrf_hash()) ?>;
    const body = new URLSearchParams();
    if (tokenName && tokenValue) body.append(tokenName, tokenValue);
    return body;
  }

  async function spinWheel() {
    if (spinning || hasSpunThisPage || !Array.isArray(prizes) || prizes.length === 0) return;

    spinning = true;
    btn.disabled = true;
    btnText.textContent = 'SPINNING...';
    showMessage('Good luck! Your result is being confirmed…', '');

    try {
      const response = await fetch(playUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: csrfFields().toString()
      });

      let data;
      try {
        data = await response.json();
      } catch (_) {
        throw new Error('Server returned an invalid response. Check the play endpoint.');
      }

      if (!response.ok || !data || data.status !== true && data.status !== 1 && data.status !== 'success') {
        throw new Error((data && data.message) || 'Spin failed. Please try again.');
      }
      if (!data.prize || data.prize.id === undefined) {
        throw new Error('Server response is missing the winning prize ID.');
      }

      const index = prizes.findIndex(function (p) { return prizeId(p) === Number(data.prize.id); });
      if (index < 0) {
        throw new Error('Winning prize is not on the displayed wheel. Refresh the page and try again.');
      }

      // Segment centers are measured from the top; pointer is fixed at 12 o’clock.
      const step = 360 / prizes.length;
      const center = index * step + step / 2;
      const target = (360 - center + 360) % 360;
      const currentMod = ((rotation % 360) + 360) % 360;
      rotation += 360 * 6 + ((target - currentMod + 360) % 360);
      wheel.style.transform = 'rotate(' + rotation + 'deg)';

      await new Promise(function (resolve) {
        wheel.addEventListener('transitionend', resolve, { once: true });
        // Fallback in case transitionend is not fired by a browser.
        window.setTimeout(resolve, 5600);
      });

      const prizeName = String(data.prize.name || prizes[index].name || 'Prize');
      const amount = data.prize.type === 'cash' && data.prize.amount !== undefined
        ? ' — ₹' + Number(data.prize.amount).toFixed(2) : '';
      showMessage('Congratulations! You won: ' + prizeName + amount, 'success');
      hasSpunThisPage = true;
      btnText.textContent = 'SPIN COMPLETED';
    } catch (error) {
      showMessage(error && error.message ? error.message : 'Something went wrong. Please try again.', 'error');
      btnText.textContent = 'TRY AGAIN';
      btn.disabled = false;
    } finally {
      spinning = false;
      if (hasSpunThisPage) btn.disabled = true;
    }
  }

  // Keep this function available to the existing inline onclick handler.
  window.spinWheel = spinWheel;
  setupWheel();

  let resizeFrame = null;
  window.addEventListener('resize', function () {
    if (spinning) return;
    window.cancelAnimationFrame(resizeFrame);
    resizeFrame = window.requestAnimationFrame(function () {
      const currentTransform = wheel.style.transform;
      setupWheel();
      wheel.style.transform = currentTransform;
    });
  });
})();
</script>

 
      <div class="mjp-panel mjp-upgrade">
         <i class="fa-solid fa-trophy trophy"></i>
         <h3>Upgrade Your Package</h3>
         <p>Get More Income Opportunities<br>&amp; Earn Higher Rewards</p>
         <a class="mjp-btn-gold" href="<?= $panel_path.'invest/investment';?>">Upgrade Now <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    <div class="mjp-panel recent_earning">
         <div class="mjp-head">
            <div class="mjp-title">Recent Transactions</div>
            <a class="mjp-btn-sm" href="<?= $panel_path.'report/income';?>">View All</a>
         </div>
            <div class="recent_data_eraning">
               <table class="table table-hover">
                  <thead>
                     <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        $currency = $this->conn->company_info('currency');
                        if($latest_earnings){
                          foreach($latest_earnings as $earnings){
                            
                          ?>
                     <tr>
                        <td></td>
                        <td><?= $earnings->source;?> Commission</td>
                        <td class="amt">+ $<?= $earnings->amount;?></td>
                        <td><?= $earnings->date;?></td>
                        <td><span class="mjp-badge">Credit</span></td>
                     </tr>
                     <?php
                        }
                        }
                        ?>
                  </tbody>
               </table>
            </div>
      </div>
      <div class="mjp-panel mjp-quick">
         <div class="mjp-head"><div class="mjp-title">Quick Actions</div></div>
         <div class="mjp-actions">
            <a href="<?= $panel_path.'deposit';?>" class="mjp-action t-blue"><i class="fa-solid fa-wallet"></i><span>Add Fund</span></a>
            <a href="<?= $panel_path.'fund/fund_withdraw';?>" class="mjp-action t-purple"><i class="fa-solid fa-arrow-up"></i><span>Withdrawal</span></a>
            <a href="<?= $panel_path.'team/team-generation';?>" class="mjp-action t-green"><i class="fa-solid fa-share-nodes"></i><span>Genealogy</span></a>
            <a href="<?= $panel_path.'report/income';?>" class="mjp-action t-gold"><i class="fa-solid fa-chart-column"></i><span>Income Report</span></a>
            <a href="<?= $panel_path.'support';?>" class="mjp-action t-blue"><i class="fa-solid fa-headset"></i><span>Support</span></a>
            <a href="<?= $panel_path.'invest/investment';?>" class="mjp-action t-blue"><i class="fa-solid fa-paper-plane"></i><span>Topup</span></a>
         </div>
      </div>
   </div>

   
   <div class="mjp-panel mjp-ref refreal_data_links">

               <div class="wallet_input">
                  <input type="text" class="form-control" id="referral_link_left" maxlength="" value="<?php echo $left_link=base_url('register?ref='.$profile->username);?>">
                  <button id="" class="copy_button" data-clipboard-text="" onclick="copyLink1('left')">
                  <i class="fa fa-copy "></i></button>
               </div>
                          
           
   </div>

   
   <div class="mjp-bottom">
      <div class="mjp-strip-item">
         <div class="mjp-ico round t-blue"><i class="fa-solid fa-user-group"></i></div>
         <div><small>Total Directs</small><b><?= $ttl_direct;?></b></div>
      </div>
      <div class="mjp-strip-item">
         <div class="mjp-ico round t-green"><i class="fa-regular fa-user"></i></div>
         <div><small>Active Directs</small><b><?= $active_direct;?></b></div>
      </div>
      <div class="mjp-strip-item">
         <div class="mjp-ico round t-purple"><i class="fa-solid fa-layer-group"></i></div>
         <div><small>Total Earning</small><b>$ <?=  number_format($total_income,2) ?></b></div>
      </div>
      <div class="mjp-strip-item">
         <div class="mjp-ico round t-gold"><i class="fa-solid fa-medal"></i></div>
         <div><small>My Rank</small><b><?= $profile->my_rank !="" ? $profile->my_rank :  'Partner';?></b></div>
      </div>
   </div>

   <div class="copyright-box">
      <h6 class="mb-1">&copy; 2026 SEORA. All Rights Reserved.</h6>
   </div>

</div><!-- /container -->
</div><!-- /section_one -->

<script>   
   function myFunction(){
   	  
   	  var credit=document.getElementById('amount').value;
   	 
   	        var tokenrate = "<?= $this->conn->company_info('token_rate');?>";
   	        var usdt_amts=credit/tokenrate;
   	  
   	  
   	        document.getElementById('token_amount').value=usdt_amts;
   	}
    
</script>
<script>
   
   $('#tabs-nav li:first-child').addClass('active');
   $('.tab-content').hide();
   $('.tab-content:first').show();
   
   // Click function
   $('#tabs-nav li').click(function(){
   $('#tabs-nav li').removeClass('active');
   $(this).addClass('active');
   $('.tab-content').hide();
   
   var activeTab = $(this).find('a').attr('href');
   $(activeTab).fadeIn();
   return false;
   });
</script>
<script>
   // FIX: only draw the chart if its canvas exists on this page
   (function(){
     var chartEl = document.getElementById('financial_overview');
     if (!chartEl) { return; }

     const data2 = {
       labels: [
         'Profit',
         'Pending'
       ],
       datasets: [{
         label: 'Income',
         data: [<?= isset($working) ? $working : 0;?>, <?= 100-(isset($working_perrs) ? $working_perrs : 0);?>],
         backgroundColor: [
               'green',
               '#cecece'
         ],
         hoverOffset: 0
       }]
     };
   
     const config2 = {
       type: 'doughnut',
       data: data2,
       options: {
         plugins: {
           legend: {
             display: false
           }
         },
         borderWidth: 0,
         cutout: '83%',
         rotation: 70
       }
     };
   
     const myChart2 = new Chart(chartEl, config2);
   })();
</script>
<script>
   $(window).on('load', function () {
       $("#closePopupBtn").click( function () {
           $("#customPopup").css("display", "none");
       });
   });
</script>



<script>
// FIX: only run the countdown if its target element exists on this page
(function(){
  var demoEl = document.getElementById("demo");
  if (!demoEl) { return; }

  var countDownDate = new Date("<?= isset($effectiveDate) ? $effectiveDate : '';?>").getTime();

  var x = setInterval(function() {

    var now = new Date().getTime();
    var distance = countDownDate - now;

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    demoEl.innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";

    if (distance < 0 || isNaN(distance)) {
      clearInterval(x);
      demoEl.innerHTML = "";
    }
  }, 1000);
})();
</script>

<br>
<br>