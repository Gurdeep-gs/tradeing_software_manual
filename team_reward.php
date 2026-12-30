<?php
error_reporting(0);


       
$code=$user_id = $this->session->userdata("user_id");
$profile = $this->profile->profile_info($code);
$currency = '$';//$this->conn->company_info('currency');
$my_act=$this->business->top_legs($code); 
    
    $legBusiness = $this->business->leg_business($code); 

           $mainLegBusiness = $legBusiness['main_leg_business'];
           $otherLegBusiness = $legBusiness['other_leg_business'];
         
?>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>

#content.app-content{
  --gold:#f6c445; --cyan:#38c6ff; --green:#2fd9a0; --pink:#ff6b9a;
  --card-a:#1a2a8a; --card-b:#3b4a82; --muted:#aab3d6; --line:rgba(255,255,255,.14);
  padding-top:24px; font-family:'Roboto',system-ui,sans-serif;
}
.rw-card, .rw-card * { font-family:'Roboto',system-ui,sans-serif; box-sizing:border-box; }

/* ---- top summary boxes ---- */
.add_amount_pending{
  --ac:var(--gold);
  display:flex;align-items:center;justify-content:space-between;gap:10px;
  padding:16px 20px;margin-bottom:16px;border-radius:16px;color:#fff;font-weight:600;
  background:linear-gradient(135deg,var(--card-a) 0%,var(--card-b) 100%);
  border:0;border-left:4px solid var(--ac);box-shadow:0 10px 26px rgba(0,0,0,.5);
}
.payout_amount_detail > div:nth-child(2) .add_amount_pending{--ac:var(--cyan)}
.payout_amount_detail > div:nth-child(3) .add_amount_pending{--ac:var(--pink)}
.add_amount_pending h5{color:#fff;font-size:15px;font-weight:500;margin:0}
.add_amount_pending span{color:var(--ac);font-size:20px;font-weight:700}

/* ---- reward card ---- */
.rw-card{
  position:relative;margin-bottom:24px;padding:22px 22px 24px;color:#fff;border-radius:20px;
  background:var(--grad);
  border:0;border-left:4px solid var(--cyan);box-shadow:0 10px 26px rgba(0,0,0,.5);
}
.rw-card.green{border-left-color:var(--green);box-shadow:0 10px 26px rgba(0,0,0,.5),0 0 0 1px rgba(47,217,160,.45)}

.rw-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}

.rw-rank{
  display:inline-block;padding:6px 14px;border-radius:12px;font-weight:700;font-size:14px;
  color:var(--gold);background:rgba(255,255,255,.06);border:1px solid var(--gold);
}

.rw-status{padding:6px 14px;border-radius:999px;font-weight:700;font-size:12px;white-space:nowrap}
.rw-status.ok{background:var(--green);color:#052a1e}
.rw-status.wait{background:rgba(246,196,69,.15);color:var(--gold);border:1px solid var(--gold)}

.rw-name{margin:14px 0 0;font-size:26px;font-weight:700;line-height:1.15;color:#fff}

.rw-row{
  display:flex;justify-content:space-between;align-items:baseline;gap:10px;
  padding:12px 0;margin-top:12px;border-top:1px solid var(--line);
  font-size:15px;color:var(--muted);font-weight:500;
}
.rw-row b{color:var(--gold);font-size:22px;font-weight:700}

.rw-criteria{padding:12px 0 6px;border-top:1px solid var(--line);font-size:15px;color:var(--muted);font-weight:500}
.rw-criteria b{color:#fff}

.rw-leg{margin-top:14px}
.rw-leg-head{display:flex;justify-content:space-between;align-items:flex-end;gap:10px;font-size:13px;color:var(--muted);font-weight:500}
.rw-leg-head em{font-style:normal;font-weight:700;font-size:14px}
.rw-track{height:8px;border-radius:99px;background:rgba(0,0,0,.35);margin-top:6px;overflow:hidden}
.rw-fill{height:100%;border-radius:99px}

.c-cyan{color:var(--cyan)} .f-cyan{background:var(--cyan)}
.c-yellow{color:var(--gold)} .f-yellow{background:var(--gold)}
.c-red{color:var(--pink)} .f-red{background:var(--pink)}

@media (max-width:575px){
  #content.app-content{padding-top:14px}
  .rw-card{padding:18px 16px 20px}
  .rw-name{font-size:22px}
}
</style>

<div id="content" class="app-content">
 
    <div class="row payout_amount_detail">
       <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
           <div class="add_amount_pending">
               <h5>Main Leg Bussiness</h5>
                <span><?= $mainLegBusiness ?? 0;?><?= $currency;?></span>
           </div>
       </div>
            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
           <div class="add_amount_pending">
               <h5>Other Leg Bussiness</h5>
                <span><?= $otherLegBusiness ?? 0;?><?= $currency;?></span>
           </div>
       </div>
   
   </div>    

   <div class="row">
           <?php

            
            $my_plan=$this->conn->runQuery('*','plan',"reward_main_target >0");
          
        $rankType = 'reward';
            if($my_plan){
                $sno=1;
                
                $allReward = [];
                for($i=0;$i<10;$i++){
               
                      $rankId=$my_plan[$i]->id;
                      $our_rank=$my_plan[$i]->rank;
                      $mainTarget =$my_plan[$i]->reward_main_target;
                      $reward =$my_plan[$i]->reward;
                      
          
                      
                      $mainLegTarget = $mainTarget;
                      $otherLegTarget = $mainTarget;
                    
                    
                    
                    $goalstatus=($mainLegBusiness >= $mainLegTarget && $otherLegBusiness >= $otherLegTarget  ? 'Achieved':'Pending');
                    $cl="";
                    
                    
                        if($goalstatus=="Achieved"){
                                       $allReward[] = [
    'rank_id'     => $rankId,
    
    'reward'      => $reward
];
                                $cl="green";    
                                $check_rank =$this->conn->runQuery('u_code','rank',"rank_type = '$rankType' and rank_id='$rankId' and u_code='$user_id' ");
                                    if(!$check_rank){
                                        $rankinsert['u_code']=$user_id;
                                        $rankinsert['rank']=$our_rank;
                                        $rankinsert['rank_id']=$rankId;
                                        $rankinsert['reward']=$reward;
                                        $rankinsert['rank_type']=$rankType;
                                        $rankinsert['is_complete']=0;
                                        $rankinsert['complete_date']=date('y-m-d H:i:s');
                                     
                                        $this->db->insert('rank',$rankinsert);
                             
                                                         
                                    }
                          
                        }    

                   
                    $mainPct  = $mainLegTarget  > 0 ? min(100, floor(($mainLegBusiness  / $mainLegTarget)  * 100)) : 100;
                  
                    $otherPct = $otherLegTarget > 0 ? min(100, floor(($otherLegBusiness / $otherLegTarget) * 100)) : 100;
                 
                 
                if($mainTarget > 0){
                    ?>
                    
        <div class="col-lg-4 col-md-6">
            <div class="rw-card <?= $cl; ?>">

                <div class="rw-top">
                    <span class="rw-rank">RANK #<?= $rankId; ?> <?=$payble ?></span>
                    <span class="rw-status <?= $goalstatus == 'Achieved' ? 'ok' : 'wait'; ?>">
                        <?= $goalstatus == 'Achieved' ? '&#10003; QUALIFIED' : 'PENDING'; ?>
                    </span>
                </div>

                <h3 class="rw-name"><?= $our_rank; ?></h3>

                <div class="rw-row">
                    <span>Required Team Vol:</span>
                    <b><?= $currency;?><?= number_format($mainTarget); ?></b>
                </div>

                <!--<div class="rw-criteria">Structure Criteria: <b>Direct Activation </b></div>-->

                <div class="rw-leg">
                    <div class="rw-leg-head">
                        <span>Main Leg : <?= $currency;?><?= number_format($mainLegBusiness ?? 0); ?> / <?= $currency;?><?= number_format($mainLegTarget); ?></span>
                        <em class="c-cyan"><?= $mainPct; ?>%</em>
                    </div>
                    <div class="rw-track"><div class="rw-fill f-cyan" style="width:<?= $mainPct; ?>%"></div></div>
                </div>

   
                <div class="rw-leg">
                    <div class="rw-leg-head">
                        <span>Other Legs : <?= $currency;?><?= number_format($otherLegBusiness ?? 0); ?> / <?= $currency;?><?= number_format($otherLegTarget); ?></span>
                        <em class="c-red"><?= $otherPct; ?>%</em>
                    </div>
                    <div class="rw-track"><div class="rw-fill f-red" style="width:<?= $otherPct; ?>%"></div></div>
                </div>

                <div class="rw-row">
                    <span>Reward:</span>
                    <b><?= $currency;?><?= number_format($reward); ?></b>
                </div>

            </div>
        </div>
         <?php
                }
                }
                
 
$highestReward = 0;
$highestRankId = 0;

if (!empty($allReward)) {

    foreach ($allReward as $row) {

        if ($row['reward'] > $highestReward) {

            $highestReward = $row['reward'];
            $highestRankId = $row['rank_id'];
        }
    }
}


if ($highestReward > 0) {

    $source = 'reward_income';

    $incomeName = $this->conn->runQuery(
        'name',
        'wallet_types',
        "slug='$source'"
    )[0]->name;

    $payble = $highestReward;
  $checkPaid = $this->conn->runQuery(
        'id',
        'transaction',
        "u_code='$user_id'
        AND source='reward_income'
        AND tx_type='income'
        AND tx_record='$highestRankId'
       "
    );

   
    if (empty($checkPaid) && $payble > 0) {

        $income = [];

        $income['u_code']       = $user_id;
        $income['tx_type']      = 'income';
        $income['source']       = $source;
        $income['debit_credit'] = 'credit';
        $income['amount']       = $payble;
        $income['tx_charge']    = 0;
           $income['tx_record']    = $highestRankId;
        $income['date']         = date('Y-m-d H:i:s');
        $income['added_on']     = date('Y-m-d H:i:s');
        $income['status']       = 1;
        $income['wallet_type']  = 'main_wallet';
        $income['remark']       = "Received $incomeName Income of $highestReward";

        if ($this->db->insert('transaction', $income)) {

            $this->update_ob->add_amnt($user_id, $source, $payble);

            $this->update_ob->add_amnt(
                $user_id,
                'main_wallet',
                $payble
            );
        }
    }
}
               
               
               
               
                
                
                
            }
            
            
            
            
            
            ?>
    </div>
    
</div>
<br>
<br>