<?php
header('Access-Control-Allow-Origin: *');
class Crons extends CI_Controller{
    public function __construct()
    {
        parent::__construct();
    }
        public function test(){
           $myactdirect = $this->team->active_pkg_user(234);
    
        
$plan = $this->conn->runQuery('roi_income, roi_boost_target','plan','1=1');
           if($myactdirect >= 5){
    $planroi = $plan[1]->roi_income;
}else{
    $planroi = $plan[0]->roi_income;
}
echo $planroi;
           print_r($myactdirect);
           die();
        $userid = '175';
        $added_on = $this->profile->profile_info($userid,'active_date')->active_date;
        
        $plan = $this->conn->runQuery('roi_income, roi_boost_target','plan','1=1');
        $enddateSevendays = date('Y-m-d H:i:s',strtotime($added_on . ' +7 days'));
        $enddate15days = date('Y-m-d H:i:s',strtotime($added_on . ' +15 days'));
        echo '<br>User package' . $user_package = $this->business->package($userid);
        
         echo '<br>active 7 days' . $active7days = count($this->team->my_actives_by_date($userid,$added_on,$enddateSevendays,$user_package));
        
        
        echo '<br>active 15 days' . $active15days = count($this->team->my_actives_by_date($userid,$added_on,$enddate15days,$user_package));
        die();
        $planroiboost = $plan[0]->roi_boost_target;
        
        if ($active15days >= 8) {
            $planroi = $plan[2]->roi_income;
        } elseif ($active7days >= 4) {
            $planroi = $plan[1]->roi_income;
        } else {
            $planroi = $plan[0]->roi_income;
        }
        
        echo '<br>'. $planroi;
        }
    
    public function roi_test(){
        $source='roi_income';
    
      $all=  $this->db->get('orders')->result_array();
      
      foreach($all as $a){
          $tx=$a['id'];
          $user_id= $a['u_code'];
    
          $amount = $a['order_amount'];
          $pkg_type= $a['pkg_type'];
          $added_on = $a['added_on'];



$plan = $this->conn->runQuery('roi_income, roi_boost_target','plan','1=1');
$enddateSevendays = date('Y-m-d H:i:s',strtotime($added_on . ' +7 days'));
$enddate15days = date('Y-m-d H:i:s',strtotime($added_on . ' +15 days'));


$active7days = count($this->team->my_actives_by_date(
                 $user_id,$added_on,$enddateSevendays));


$active15days = count($this->team->my_actives_by_date(
        $user_id,$added_on,$enddate15days));

$planroiboost = $plan[0]->roi_boost_target;

if ($active15days >= 8) {
    $planroi = $plan[2]->roi_income;
} elseif ($active7days >= 4) {
    $planroi = $plan[1]->roi_income;
} else {
    $planroi = $plan[0]->roi_income;
}



       $payable = $amount *  $planroi/100;  
  
                       if($payable >0 ){
                    
                    $income=array(); 
                    $income['u_code']=$user_id;
                    $income['tx_type']='income';
                    $income['source']=$source;
                    $income['debit_credit']='credit';
                    $income['amount']=$payable; 
                    $income['date']=date('Y-m-d H:i:s');             
                    $income['wallet_type']='main_wallet';
                    $income['status']=1;
                    $income['tx_record']=$tx;
                    $income['remark']="Recieve $source Roi Income of amount $payable from Package $amount";
                 print_r($income);
                  if($this->db->insert('transaction',$income)){
                        $income_lvl=$income['amount'];
                        $this->update_ob->add_amnt($user_id,$source,$income_lvl);
                        $this->update_ob->add_amnt($user_id,'main_wallet',$income_lvl);
                      $this->distribute->level_destribute($userid,$income_lvl,10);
                       
                  }
                }
      }
    //   print_r($all);
    }
    
    public function trade_cron()
{
  
   $this->db->insert('testing',['remark'=>'Working']);
    $all = $this->conn->runQuery(
        '*',
        'trade_orders',
        "status = 1"
    );

    if (empty($all)) {
        return;
    }

    foreach ($all as $a) {

        $userid = (int) $a->u_code;
       $this->order->tradeProfit($userid);
  
}

}   
    
  
       public function monthly_wallet_washout() {
        
    $source = "upline";
    echo "Start Closing";
    $all_cr_array = $this->conn->runQuery('*', 'users', "active_status=1");

    foreach ($all_cr_array as $user_details) {
        $userid = $user_details->id;
         $user_active_date = $user_details->active_date;
        
        $last_withdrawal = $this->conn->runQuery(
            'MAX(date) as last_date',
            'transaction',
            "u_code = $userid AND tx_type = 'withdrawal' AND wallet_type = 'main_wallet'"
        )[0]->last_date;
        
          if(!empty($last_withdrawal)){
            $active_date = $last_withdrawal;
            }else{
             $active_date = $user_active_date;   
            }// Activation date


       
        $active_date_obj = new DateTime(date('Y-m-d', strtotime($active_date)));
        $current_date_obj = new DateTime(date('Y-m-d'));
        
        $days_diff = $current_date_obj->diff($active_date_obj)->days;
        
  

        if ($days_diff > 30) {
            // Get current main wallet balance
            $main_wallet_balance = $this->update_ob->wallet($userid, 'main_wallet');
   
            if ($main_wallet_balance > 0) {
                $half_amount = $main_wallet_balance / 2;
                
                
                
               // upline income distribute
               $this->distribute->upline_destribute($userid,$half_amount);
               
               
               
                // Debit full wallet from user (washout)
                $debit_array = array(
                    'u_code' => $userid,
                    'tx_type' => 'washout',
                    'source' => 'main_wallet_washout',
                    'debit_credit' => 'debit',
                    'amount' => $main_wallet_balance,
                    'date' => date('Y-m-d H:i:s'),
                    'wallet_type' => 'main_wallet',
                    'status' => 1,
                    'remark' => "Main Wallet washout after 1 month of no withdrawal"
                );
                $this->db->insert('transaction', $debit_array);
                $this->update_ob->add_amnt($userid, 'main_wallet', -$main_wallet_balance); // Deduct balance
            }
        }
      echo "End Closing";
    }
}


    
    
    
    
//   public function roi_poin() {
    
//     $all_cr_array = $this->conn->runQuery('*', 'users', "active_status = 1");
    
    
//     foreach($all_cr_array as $user) {
//         $userid = $user->id;
//       /* 
//         // Calculate the sum of the ROI income for the user within the date range
//         $checks_s = $this->conn->runQuery(
//             'SUM(amount) as amt',
//             'transaction',
//             "u_code = $userid AND tx_type = 'income' AND source = 'roi' AND added_on >= '2024-06-02' AND added_on <= '2024-07-01'"
//         )[0]->amt;

//         // Update the user's main wallet with the calculated sum
//         $this->update_ob->add_amnt($userid, 'main_wallet', $checks_s); 
        
        
//         */
        
//                          $datetime=date('d');
                     
//                   if(1  == $datetime){
                        
//                           $pre_month = date('Y-m-d', strtotime('-1 month'));
//                          $checks_s=$this->conn->runQuery('SUM(amount) as amt','transaction',"u_code= $userid and tx_type='income'  and source='roi' and added_on >= '$pre_month'")[0]->amt;
                       
//                       $this->update_ob->add_amnt($userid,'main_wallet',$checks_s);
//                      }
                        
        
//     }
// }
 
  
    
    
    
    
    public function roi(){
        $source="roi";
        
        $all_cr_array =$this->conn->runQuery('*','orders',"status=1");

    
        foreach($all_cr_array as $user_details){
            $userid = $user_details->u_code;
            $tx = $user_details->id;
            $order_amount = $user_details->order_amount;
            $active_date=$user_details->added_on;
      
                $plan = $this->conn->runQuery('*','plan',"1=1");
                if($plan){
                 $roi = $plan[0]->roi_income;
                 $roi_valid = $plan[0]->roi_valid;
                   
                $payable = $order_amount * $roi/100;
               
                
                $profile_info = $this->profile->profile_info($userid,'name,income_status');
                $name=$profile_info->name;
                $income_status=$profile_info->income_status;
            
            
                        $checks=$this->conn->runQuery('SUM(amount) as amt','transaction',"u_code= $userid and tx_type='income' and source='roi'")[0]->amt;
                        $my_package=$this->business->package($userid);
                        $valid = $my_package >= $checks;
                if($payable >0 &&  $income_status == 1 && $valid){
                    
                    $income=array(); 
                    $income['u_code']=$userid;
                    $income['tx_type']='income';
                    $income['source']=$source;
                    $income['debit_credit']='credit';
                    $income['amount']=$payable; 
                    $income['date']=date('Y-m-d H:i:s');             
                    $income['wallet_type']='main_wallet';
                    $income['status']=1;
                    $income['tx_record']=$tx;
                    $income['remark']="Recieve $source Roi Income of amount $payable from Package $order_amount";
                 
                  if($this->db->insert('transaction',$income)){
                        $income_lvl=$income['amount'];
                        $this->update_ob->add_amnt($userid,$source,$income_lvl);
                        $this->update_ob->add_amnt($userid,'main_wallet',$income_lvl);
                        $this->distribute->level_destribute($userid,$income_lvl,10);
                       
                  }
                }
                  
             
            }
                      
            //       $this->roi_poin();    
            //  $this->clear_form_submit();
            
        }
        
    }
    
    
  
     
    public function clear_form_submit(){
       
        
        $this->db->empty_table('form_request'); 
    }
    
    // public function check_id(){
    //      $this->distribute->upline_income_destribute(25,2500,20);
    // }
    
    
    
   
}