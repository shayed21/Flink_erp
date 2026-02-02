<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Prime_model extends CI_Model {

public function get_data($table,$where = false,$fields = false,$join_table = false,$other = false)
  {
  if ($fields != false)
    {
    foreach ($fields as $coll => $value)
      {
      $this->db->select($value);
      }
    }

  $this->db->from($table);

  if($join_table != false)
    {
    if(is_array($other) && array_key_exists('join',$other))
      {
      foreach($join_table as $coll => $value)
        {
        $this->db->join($coll, $value, $other['join']);
        }
      }
    else
      {
      foreach($join_table as $coll => $value)
        {
        $this->db->join($coll, $value);
        }
      }
    }

  if($where != false)
    {
    $this->db->where($where);
    }

  if($other != false)
    {
    if(array_key_exists('or_where', $other))
      {
      $this->db->or_where($other['or_where']);
      }
    if(array_key_exists('order_by', $other))
      {
      $this->db->order_by($other['order_by'], 'desc');
      }
    if(array_key_exists('group_by', $other))
      {
      $this->db->group_by($other['group_by']);
      }
    if(array_key_exists('limit', $other))
      {
      if(array_key_exists('offset', $other))
        {
        $this->db->limit($other['limit'], $other['offset']);
        }
      else
        {
        $this->db->limit($other['limit']);
        }
      }

    if(array_key_exists('like', $other))
      {
      foreach ($other['like'] as $key => $value)
        {
        $this->db->like($key, $value);
        }
      }
    if(array_key_exists('or_like', $other))
      {
      foreach ($other['or_like'] as $key => $value)
        {
        $this->db->or_like($key, $value);
        }
      }
    }
  $query = $this->db->get();

  $result = $query->result_array();

  return $result;
}

public function insert_data($table,$data)
  {
  $this->db->insert($table,$data);
  
  return $this->db->insert_id();
}

public function update_data($table,$data = false,$where = false)
  {
  $this->db->update($table,$data,$where);

  return $this->db->affected_rows();
}

public function delete_data($table, $where)
  {
  $this->db->where($where);
  $this->db->delete($table);
  
  return $this->db->affected_rows();
}

public function count_all($tbl)
  {
  return $this->db->count_all($tbl);
}

public function all_query($sql)
  {
  return $result = $this->db->query($sql)->result_array();
}

public function company_details()
  {
  $query = $this->db->select('*')
              ->from('com_profile')
              ->where('com_pid',1)
              ->get()
              ->row();
  return $query;  
}

public function check_email($empemail)
  {
  return $this->db->select('*')
                  ->from('users')
                  ->where('email',$empemail)
                  ->get()
                  ->row();
}

public function check_mobile_number($mid)
  {
  return $this->db->select('*')
                  ->from('users')
                  ->where('mobile',$mid)
                  ->get()
                  ->row();
}

public function get_profile_data()
  {
  $query = $this->db->select('*')
                ->from('users')
                ->where('uid',$_SESSION['uid'])
                ->get()
                ->row();
  return $query;
}

public function current_password_check($cpassword)
  {
  return $this->db->select('*')
                ->from('users')
                ->where('password',$cpassword)
                ->get()
                ->row();
}

public function total_category()
  {
  $query = $this->db->select('*')
                ->from('categories')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_unit()
  {
  $query = $this->db->select('*')
                ->from('sma_units')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_expense_type()
  {
  $query = $this->db->select('*')
                ->from('cost_type')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_depertment()
  {
  $query = $this->db->select('*')
                ->from('department')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_bank_account()
  {
  $query = $this->db->select('*')
                ->from('bankaccount')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_mobile_account()
  {
  $query = $this->db->select('*')
                ->from('mobileaccount')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_user_type()
  {
  $query = $this->db->select('*')
                ->from('access_lavels')
                ->where('ax_id >',2)
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_balance_transfer()
  {
  $query = $this->db->select('SUM(amount) as total')
                ->from('transfer_account')
                ->get()
                ->row();

  return $query;
}

public function get_category_data($id)
  {
  $query = $this->db->select('*')
                ->from('categories')
                ->where('catid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_unit_data($id)
  {
  $query = $this->db->select('*')
                ->from('sma_units')
                ->where('untid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_cost_type_data($id)
  {
  $query = $this->db->select("*")
                  ->from('cost_type')
                  ->where('ctid',$id)
                  ->get()
                  ->row();
  return $query;  
}

public function get_dept_data($id)
  {
  $query = $this->db->select('*')
                  ->from('department')
                  ->where('dptid',$id)
                  ->get()
                  ->row();
  return $query; 
}

public function get_bank_account($id)
  {
  $query = $this->db->select('*')
                ->from('bankaccount')
                ->where('ba_id',$id)
                ->get()
                ->row();
  return $query;
}

public function get_mobile_transaction($id)
  {
  $query = $this->db->select('*')
                ->from('mobileaccount')
                ->where('ma_id',$id)
                ->get()
                ->row();
  return $query;
}

public function get_user_role_data($id)
  {
  $query = $this->db->select('*')
                ->from('access_lavels')
                ->where('ax_id',$id)
                ->get()
                ->row();
  return $query;
}

public function total_customer()
  {
  $query = $this->db->select('*')
                ->from('customers')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_supplier()
  {
  $query = $this->db->select('*')
                ->from('suppliers')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_employee()
  {
  $query = $this->db->select('*')
                ->from('employees')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_user()
  {
  $query = $this->db->select('*')
                ->from('users')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function get_customer_data($id)
  {
  $query = $this->db->select('*')
                  ->from('customers')
                  ->where('custid',$id)
                  ->get()
                  ->row();
  return $query; 
}

public function get_supplier_data($id)
  {
  $query = $this->db->select('*')
                  ->from('suppliers')
                  ->where('supid',$id)
                  ->get()
                  ->row();
  return $query; 
}

public function get_emp_data($id)
  {
  $query = $this->db->select('*')
                  ->from('employees')
                  ->where('empid',$id)
                  ->get()
                  ->row();
  return $query; 
}

public function get_employee()
  {
  $emp = $this->db->select('empid')
                ->from('users')
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
  return $value['empid'];
  },$emp);
    //var_dump($emp_id); exit();
  if($emp_id)
    {
    $empid = $emp_id;
    }
  else
    {
    $empid = 0;
    }
    //var_dump($empid); exit();
  return $this->db->select('empid,empCode,empName')
              ->from('employees')
              ->where_not_in('empid',$empid)
              ->get()
              ->result();
}

public function get_user_data($id)
  {
  $query = $this->db->select('*')
                ->from('users')
                ->where('uid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_stock_data($id)
  {
  $query = $this->db->select('*')
                ->from('stock')
                ->where('pid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_product_stock_data()
  {
  $emp = $this->db->select('pid')
                ->from('products')
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
  return $value['pid'];
  },$emp);
    //var_dump($emp_id); exit();
  if($emp_id)
    {
    $empid = $emp_id;
    }
  else
    {
    $empid = 0;
    }
      
  $query = $this->db->select('
                        stock.*,
                        products.pName,
                        products.pCode,
                        products.pprice,
                        products.sprice,
                        products.catid,
                        products.untid')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where_in('stock.pid',$empid)
                ->where('tquantity > 0')
                ->get()
                ->result();
  return $query;  
}

public function get_product_sstock_data($catid)
  {
  $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('catid',$catid)
                ->where('tquantity > 0')
                ->get()
                ->result();
  return $query;  
}

public function get_product_ptype_sstock_data($catid)
  {
  if($catid == 1)
    {
    $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('tquantity > 0')
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('dtquantity > 0')
                ->get()
                ->result();
    }
  return $query;  
}

public function get_purchses_data()
  {
  $query = $this->db->select('
                          purchase.*,
                          suppliers.supCode,
                          suppliers.supName')
                  ->from('purchase')
                  ->join('suppliers','suppliers.supid = purchase.supid','left')
                  ->get()
                  ->result();
  return $query;
}

public function get_dpurchses_data($sdate,$edate,$supid)
  {
  if($supid == 'All')
    {
    $query = $this->db->select('
                        purchase.*,
                        suppliers.supCode,
                        suppliers.supName')
                ->from('purchase')
                ->join('suppliers','suppliers.supid = purchase.supid','left')
                ->where('purchase.puDate >=',$sdate)
                ->where('purchase.puDate <=',$edate)
                ->get()
                ->result();
      }
    else
      {
      $query = $this->db->select('
                        purchase.*,
                        suppliers.supCode,
                        suppliers.supName')
                  ->from('purchase')
                  ->join('suppliers','suppliers.supid = purchase.supid','left')
                  ->where('purchase.puDate >=',$sdate)
                  ->where('purchase.puDate <=',$edate)
                  ->where('purchase.supid',$supid)
                  ->get()
                  ->result();
      }
  return $query;  
}

public function get_mpurchses_data($month,$year,$supid)
  {
  if($supid == 'All')
    {
    $query = $this->db->select('
                        purchase.*,
                        suppliers.supCode,
                        suppliers.supName')
                ->from('purchase')
                ->join('suppliers','suppliers.supid = purchase.supid','left')
                ->where('MONTH(puDate)',$month)
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('
                        purchase.*,
                        suppliers.supCode,
                        suppliers.supName')
                ->from('purchase')
                ->join('suppliers','suppliers.supid = purchase.supid','left')
                ->where('MONTH(puDate)',$month)
                ->where('YEAR(puDate)',$year)
                ->where('purchase.supid',$supid)
                ->get()
                ->result();
    }
  return $query;  
}

public function get_ypurchses_data($year,$supid)
  {
  if($supid == 'All')
    {
    $query = $this->db->select('
                        purchase.*,
                        suppliers.supCode,
                        suppliers.supName')
                ->from('purchase')
                ->join('suppliers','suppliers.supid = purchase.supid','left')
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('
                        purchase.*,
                        suppliers.supCode,
                        suppliers.supName')
                ->from('purchase')
                ->join('suppliers','suppliers.supid = purchase.supid','left')
                ->where('YEAR(puDate)',$year)
                ->where('purchase.supid',$supid)
                ->get()
                ->result();
    }
  return $query;  
}

public function get_sales_data()
  {
  $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                  ->from('sales')
                  ->join('customers','customers.custid = sales.custid','left')
                  ->get()
                  ->result();
  return $query;  
}

public function get_dsales_data($sdate,$edate,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.custid',$custid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_msales_data($month,$year,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.custid',$custid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_ysales_data($year,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          sales.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.custid',$custid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function voucher_cust_ledger_data($custid)
  {
  $status = ['1','3','5','9'];
  $query = $this->db->select("*")
                  ->FROM('vaucher')
                  ->WHERE('custid',$custid)
                  ->where_in('vuType',$status)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_dcust_ledger_data($custid,$sdate,$edate)
  {
  $status = ['1','3','5','9'];
  $query = $this->db->select("*")
                  ->FROM('vaucher')
                  ->WHERE('custid',$custid)
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->where_in('vuType',$status)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_mcust_ledger_data($custid,$month,$year)
  {
  $status = ['1','3','5','9'];
  $query = $this->db->select("*")
                  ->FROM('vaucher')
                  ->WHERE('custid',$custid)
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->where_in('vuType',$status)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_ycust_ledger_data($custid,$year)
  {
  $status = ['1','3','5','9'];
  $query = $this->db->select("*")
                  ->FROM('vaucher')
                  ->WHERE('custid',$custid)
                  ->where('YEAR(vuDate)',$year)
                  ->where_in('vuType',$status)
                  ->get()
                  ->result();
  return $query;  
}

public function get_svoucher_data($sid)
  {
  $status = ['2','4','6'];
  $query = $this->db->select('*')
              ->from('vaucher')
              ->where('supid',$sid)
              ->where_in('vuType',$status)
              ->get()
              ->result();

  return $query;  
}

public function get_dsvoucher_data($sdate,$edate,$sid)
  {
  $status = ['2','4','6'];
  $query = $this->db->select('*')
                  ->from('vaucher')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->where('supid',$sid)
                  ->where_in('vuType',$status)
                  ->get()
                  ->result();

  return $query;  
}

public function get_msvoucher_data($month,$year,$sid)
  {
  $status = ['2','4','6'];
  $query = $this->db->select('*')
              ->from('vaucher')
              ->where('MONTH(vuDate)',$month)
              ->where('YEAR(vuDate)',$year)
              ->where('supid',$sid)
              ->where_in('vuType',$status)
              ->get()
              ->result();

  return $query;  
}

public function get_ysvoucher_data($year,$sid)
  {
  $status = ['2','4','6'];
  $query = $this->db->select('*')
              ->from('vaucher')
              ->where('YEAR(vuDate)',$year)
              ->where('supid',$sid)
              ->where_in('vuType',$status)
              ->get()
              ->result();

  return $query;  
}

public function get_customer_due_data($id)
  {
  $customer = $this->db->select("balance")
                      ->FROM('customers')
                      ->WHERE('custid',$id)
                      ->get()
                      ->row();

  $tsale = $this->db->select("SUM(tAmount) as total,SUM(pAmount) as ptotal,SUM(dAmount) as dtotal")
                  ->FROM('sales')
                  ->WHERE('custid',$id)
                  ->get()
                  ->row();

  $tvpaid = $this->db->select("SUM(tcAmount) as total")
                    ->FROM('vaucher')
                    ->WHERE('vuType',5)
                    ->WHERE('custid',$id)
                    ->get()
                    ->row();

  $treturn = $this->db->select("SUM(pAmount) as total")
                    ->FROM('returns')
                    ->WHERE('custid',$id)
                    ->get()
                    ->row();

  $ssale = $this->db->select("SUM(tAmount) as total,SUM(pAmount) as ptotal,SUM(dAmount) as dtotal")
                    ->FROM('service_sale')
                    ->WHERE('custid',$id)
                    ->get()
                    ->row();

  $tdue = (($tsale->dtotal+$customer->balance+$ssale->dtotal)-($treturn->total+$tvpaid->total));

  return $tdue;  
}

public function get_supplier_due_data($id)
  {
  $customer = $this->db->select("balance")
                      ->FROM('suppliers')
                      ->WHERE('supid',$id)
                      ->get()
                      ->row();

  $tpur = $this->db->select("SUM(tAmount) as total,SUM(pAmount) as ptotal,SUM(dAmount) as dtotal")
                    ->FROM('purchase')
                    ->WHERE('supid',$id)
                    ->get()
                    ->row();

  $tvpaid = $this->db->select("SUM(tdAmount) as total")
                      ->FROM('vaucher')
                      ->WHERE('supid',$id)
                      ->WHERE('vuType',6)
                      ->get()
                      ->row();
  
  $tprtn = $this->db->select("SUM(tAmount) as total")
                    ->FROM('preturns')
                    ->WHERE('supid',$id)
                    ->get()
                    ->row();

  $tdue = (($customer->balance+$tpur->dtotal)-($tvpaid->total+ $tprtn->total));

  return $tdue;  
}

public function get_credit_chart_account_data()
  {
  $status = ['3','4'];
  $query = $this->db->select('*')
              ->from('child_atype')
              //->where_in('catid',$status)
              ->get()
              ->result();

  return $query;  
}

public function get_debit_chart_account_data()
  {
  $status = ['1','2','5'];
  $query = $this->db->select('*')
              ->from('child_atype')
              //->where_in('catid',$status)
              ->where_in('matid',33)
              ->get()
              ->result();

  return $query;  
}

public function total_sale()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('sales')
                  ->get()
                  ->row();
  return $query;  
}

public function total_purchase()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('purchase')
                  ->get()
                  ->row();
  return $query;  
}

public function total_service_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total,SUM(`cAmount`) as ctotal")
                  ->FROM('service_sale')
                  ->get()
                  ->row();
  return $query;  
}

public function total_stock()
  {
  $query = $this->db->select('SUM(`tquantity`) as total')
                ->from('stock')
                ->get()
                ->row();
  return $query;
}

public function today_sales_amount()
  {
  $date = date('Y-m-d');
  
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('sales')
                  ->where('saDate',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_purchases_amount()
  {
  $date = date('Y-m-d');
  
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('purchase')
                  ->where('puDate',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_cvoucher_amount()
  {
  $date = date('Y-m-d');
  $status = ['2','4','6'];

  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('vuDate',$date)
                  ->where('vuType',5)
                  ->get()
                  ->row();
  return $query;  
}

public function today_dvoucher_amount()
  {
  $date = date('Y-m-d');
  $status = ['2','4','6'];
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('vuDate',$date)
                  ->where('vuType',6)
                  ->get()
                  ->row();
  return $query;  
}

public function get_major_account_type_data($id)
  {
  $query = $this->db->select('*')
                  ->from('major_atype')
                  ->where('matid',$id)
                  ->get()
                  ->row();

  return $query;  
}

public function get_sub_account_data($id)
  {
  $query = $this->db->select('*')
                    ->from('major_atype')
                    ->where('catid',$id)
                    ->get()
                    ->result();

  return $query;  
}

public function get_chart_account_type_data($id)
  {
  $query = $this->db->select('sub_atype.*,major_atype.scaType')
                    ->from('sub_atype')
                    ->join('major_atype','major_atype.matid = sub_atype.matid','left')
                    ->where('satid',$id)
                    ->get()
                    ->row();
  return $query;  
}







public function check_user_email($id)
  {
  $query = $this->db->select('*')
                ->from('users')
                ->where('email',$id)
                ->get();

  $count_row = $query->num_rows();

  if($count_row == 0)
    {
    return 1;
    }
  else
    {
    return 0;
    }
}

public function get_user_notice()
  {
  $query = $this->db->select('*')
                    ->from('notice')
                    ->or_where('ntype','All')
                    ->or_where('ntype',$_SESSION['uid'])
                    ->order_by('nid','DESC')
                    ->get()
                    ->result();
  return $query;
}

public function get_salesdata($sid)
  {
  return $this->db->select('
                    sales.*,
                    customers.*')
                ->from('sales')
                ->join('customers','customers.custid = sales.custid','left')
                //->join('employees','employees.empid = sales.employee','left')
                ->where('said',$sid)
                ->get()
                ->row();
}

public function get_sales_products_data($sid)
  {
  return $this->db->select('sale_product.*,products.pid,products.pName')
                ->from('sale_product')
                ->join('products','products.pid = sale_product.pid','left')
                ->where('said',$sid)
                ->get()
                ->result();
}

public function get_sales_customer_data($id)
  {
  $cust = $this->db->select('custid')
                  ->from('sales')
                  ->where('said',$id)
                  ->get()
                  ->row();
                  
  $query = $this->db->select('custMobile')
                  ->from('customers')
                  ->where('custid',$cust->custid)
                  ->get()
                  ->row();
  return $query; 
}

public function supplier_purchases_due_details($id,$sid)
  {
  $query = $this->db->select("SUM(`dAmount`) as total")
                  ->FROM('purchase')
                  ->where_not_in('puid',$id)
                  ->where('supid',$sid)
                  ->get()
                  ->row();
  return $query;  
}

public function supplier_paid_details($sid)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->where('supid',$sid)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function customer_sales_due_details($id,$cusid)
  {
  $query = $this->db->select("SUM(`dAmount`) as total")
                  ->FROM('sales')
                  ->where_not_in('said',$id)
                  ->WHERE('custid',$cusid)
                  ->get()
                  ->row();
  return $query;  
}

public function customer_vaucher_paid_details($cusid)
  {
  $query = $this->db->select('SUM(`tcAmount`) as total')
                  ->from('vaucher')
                  ->where('custid',$cusid)
                  ->where('vuType','Credit Voucher')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query; 
}

public function customer_returns_details($cusid)
  {
  $query = $this->db->select('SUM(`pAmount`) as total')
                  ->from('returns')
                  ->where('custid',$cusid)
                  ->get()
                  ->row();
  return $query; 
}

public function total_sales_amount()
  {
  if($_SESSION['role'] == 2)
    {
    $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->get()
                  ->row();
    }
  else
    {
    $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('regby',$_SESSION['uid'])
                  ->get()
                  ->row();
    }
  return $query;  
}

public function total_purchases_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->get()
                  ->row();
  return $query;  
}

public function total_emp_payments_amount()
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$_SESSION['compid'])
                  ->get()
                  ->row();
  return $query;  
}

public function total_returns_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->get()
                  ->row();
  return $query;  
}

public function total_cvoucher_amount()
  {
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_dvoucher_amount()
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_svoucher_amount()
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_dsales_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('sales.saDate >=', $sdate)
                  ->where('sales.saDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function total_dpurchases_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('puDate >=', $sdate)
                  ->where('puDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function total_demp_payments_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->WHERE('compid',$_SESSION['compid'])
                  ->where('regdate >=', $sdate)
                  ->where('regdate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function total_dreturns_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('srDate >=', $sdate)
                  ->where('srDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function total_dcvoucher_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_ddvoucher_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_dsvoucher_amount($sdate,$edate)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_msales_amount($month,$year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('MONTH(sales.regdate)',$month)
                  ->where('YEAR(sales.regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_mpurchases_amount($month,$year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('MONTH(puDate)',$month)
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_memp_payments_amount($month,$year)
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->WHERE('compid',$_SESSION['compid'])
                  ->where('MONTH(regdate)',$month)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_mreturns_amount($month,$year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('MONTH(srDate)',$month)
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_mcvoucher_amount($month,$year)
  {
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_mdvoucher_amount($month,$year)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_msvoucher_amount($month,$year)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_ysales_amount($year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('YEAR(sales.regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_ypurchases_amount($year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_yemp_payments_amount($year)
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->WHERE('compid',$_SESSION['compid'])
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_yreturns_amount($year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function total_ycvoucher_amount($year)
  {
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('YEAR(vuDate)',$year)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_ydvoucher_amount($year)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('YEAR(vuDate)',$year)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function total_ysvoucher_amount($year)
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('YEAR(vuDate)',$year)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function sales_cust_ledger_data($custid)
  {
  $query = $this->db->select("*")
                  ->FROM('sales')
                  ->WHERE('custid',$custid)
                  ->get()
                  ->result();
  return $query;  
}

public function return_cust_ledger_data($custid)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->WHERE('custid',$custid)
                  ->get()
                  ->result();
  return $query;  
}

public function sales_dcust_ledger_data($custid,$sdate,$edate)
  {
  $query = $this->db->select("*")
                  ->FROM('sales')
                  ->WHERE('custid',$custid)
                  ->where('saDate >=', $sdate)
                  ->where('saDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function return_dcust_ledger_data($custid,$sdate,$edate)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->WHERE('custid',$custid)
                  ->where('srDate >=', $sdate)
                  ->where('srDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function sales_mcust_ledger_data($custid,$month,$year)
  {
  $query = $this->db->select("*")
                  ->FROM('sales')
                  ->WHERE('custid',$custid)
                  ->where('MONTH(saDate)',$month)
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function return_mcust_ledger_data($custid,$month,$year)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->WHERE('custid',$custid)
                  ->where('MONTH(srDate)',$month)
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function sales_ycust_ledger_data($custid,$year)
  {
  $query = $this->db->select("*")
                  ->FROM('sales')
                  ->WHERE('custid',$custid)
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function return_ycust_ledger_data($custid,$year)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->WHERE('custid',$custid)
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function get_voucher_data()
  {
  $query = $this->db->select("*")
                  ->from('vaucher')
                  ->where('status',1)
                  ->get()
                  ->result();
  return $query;  
}

public function get_dall_voucher_data($sdate,$edate,$vtype)
  {
  if($vtype == 'All')
    {
    $query = $this->db->select("*")
                    ->from('vaucher')
                    ->where('vuDate >=', $sdate)
                    ->where('vuDate <=', $edate)
                    ->where('status',1)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select("*")
                    ->from('vaucher')
                    ->where('vuDate >=', $sdate)
                    ->where('vuDate <=', $edate)
                    ->where('vuType',$vtype)
                    ->where('status',1)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_mall_voucher_data($month,$year,$vtype)
  {
  if($vtype == 'All')
    {
    $query = $this->db->select("*")
                    ->from('vaucher')
                    ->where('MONTH(vuDate)',$month)
                    ->where('YEAR(vuDate)',$year)
                    ->where('status',1)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select("*")
                    ->from('vaucher')
                    ->where('MONTH(vuDate)',$month)
                    ->where('YEAR(vuDate)',$year)
                    ->where('vuType',$vtype)
                    ->where('status',1)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_yall_voucher_data($year,$vtype)
  {
  if($vtype == 'All')
    {
    $query = $this->db->select("*")
                    ->from('vaucher')
                    ->where('YEAR(vuDate)',$year)
                    ->where('status',1)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select("*")
                    ->from('vaucher')
                    ->where('YEAR(vuDate)',$year)
                    ->where('vuType',$vtype)
                    ->where('status',1)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function today_emp_payments_amount()
  {
  $d = date('d');
  $m = date('m');
  $y = date('Y');
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$_SESSION['compid'])
                  ->where('DAY(regdate)',$d)
                  ->where('MONTH(regdate)',$m)
                  ->where('YEAR(regdate)',$y)
                  ->get()
                  ->row();
  return $query;  
}

public function today_returns_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('srDate',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_due_payment()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`amount`) as total")
                  ->FROM('sales_payment')
                  ->where('DATE(regdate)',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_bank_withdraw()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`amount`) as total")
                  ->FROM('transfer_account')
                  ->where('facType','Bank')
                  ->where('DATE(regdate)',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_bank_transfer()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`amount`) as total")
                  ->FROM('transfer_account')
                  ->where('sacType','Bank')
                  ->where('DATE(regdate)',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_svoucher_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('vuType',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_sales_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('saDate <',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_purchases_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('puDate <',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_emp_payments_amount()
  {
  $d = date('d');
  $m = date('m');
  $y = date('Y');
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$_SESSION['compid'])
                  ->where('DAY(regdate) <',$d)
                  ->where('MONTH(regdate) <=',$m)
                  ->where('YEAR(regdate) <=',$y)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_returns_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('srDate <',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_cvoucher_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('vuDate <',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_dvoucher_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('vuDate <',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function pre_svoucher_amount()
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('vuDate <',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function get_dspurchase_data($sdate,$edate,$sid)
  {
  $query = $this->db->select('*')
                  ->from('purchase')
                  ->where('puDate >=', $sdate)
                  ->where('puDate <=', $edate)
                  ->where('supid',$sid)
                  ->get()
                  ->result();

  return $query;  
}

public function get_dspreturn_data($sdate,$edate,$sid)
  {
  $query = $this->db->select('*')
                  ->from('preturns')
                  ->where('prDate >=', $sdate)
                  ->where('prDate <=', $edate)
                  ->where('supid',$sid)
                  ->get()
                  ->result();

  return $query;  
}

public function get_mspurchase_data($month,$year,$sid)
  {
  $query = $this->db->select('*')
                  ->from('purchase')
                  ->where('MONTH(puDate)',$month)
                  ->where('YEAR(puDate)',$year)
                  ->where('supid',$sid)
                  ->get()
                  ->result();

  return $query;  
}

public function get_mspreturn_data($month,$year,$sid)
  {
  $query = $this->db->select('*')
                  ->from('preturns')
                  ->where('MONTH(prDate)',$month)
                  ->where('YEAR(prDate)',$year)
                  ->where('supid',$sid)
                  ->get()
                  ->result();

  return $query;  
}

public function get_yspurchase_data($year,$sid)
  {
  $query = $this->db->select('*')
              ->from('purchase')
              ->where('YEAR(puDate)',$year)
              ->where('supid',$sid)
              ->get()
              ->result();

  return $query;  
}

public function get_yspreturn_data($year,$sid)
  {
  $query = $this->db->select('*')
                  ->from('preturns')
                  ->where('YEAR(prDate)',$year)
                  ->where('supid',$sid)
                  ->get()
                  ->result();

  return $query;  
}

public function total_notice()
  {
  $query = $this->db->select('*')
                ->from('notice')
                ->or_where('ntype','All')
                ->or_where('ntype',$_SESSION['uid'])
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function product_fetch_data($compid)
  {
  $this->db->order_by("pid","DESC");
  $this->db->where('compid', $compid);
  $query = $this->db->get("products");
  
  return $query->result();
}

public function insert_product_data($data)
  {
  $this->db->insert_batch('products',$data);
}

public function get_purchase_payment($id)
  {
  $query = $this->db->select('pAmount,dAmount')
              ->from('purchase')
              ->where('puid',$id)
              ->get()
              ->row();
  return $query; 
}

public function get_sales_payment($id)
  {
  $query = $this->db->select('pAmount,dAmount')
              ->from('sales')
              ->where('said',$id)
              ->get()
              ->row();
  return $query; 
}

public function total_voucher()
    {
    $query = $this->db->select("SUM(`tdAmount`) as total")
                    ->FROM('vaucher')
                    ->where('status',1)
                    ->get()
                    ->row();
    return $query;  
}

public function customer_fetch_data($compid)
  {
  $this->db->where('compid',$compid);
  $query = $this->db->get("customers");
  return $query->result();
}

public function insert_customer_data($data)
  {
  $this->db->insert_batch('customers',$data);
}

public function supplier_fetch_data($compid)
  {
  $this->db->order_by("supid","DESC");
  $this->db->where('compid',$compid);
  $query = $this->db->get("suppliers");
  return $query->result();
}

public function insert_supplier_data($data)
  {
  $this->db->insert_batch('suppliers',$data);
}

public function count_all_user()
  {
  $query = $this->db->select('*')
                ->from('users')
                ->where('userrole',2)
                ->get();

  $count_row = $query->num_rows();
  return $count_row;
}

public function count_all_active_user()
  {
  $query = $this->db->select('*')
                ->from('users')
                ->where('userrole',2)
                ->where('status','Active')
                ->get();

  $count_row = $query->num_rows();
  return $count_row;
}

public function count_all_inactive_user()
  {
  $query = $this->db->select('*')
                ->from('users')
                ->where('userrole',2)
                ->where('status','Inactive')
                ->get();

  $count_row = $query->num_rows();
  return $count_row;
}

public function count_all_today_user()
  {
  $d = date('d'); $m = date('m'); $y = date('Y');

  $query = $this->db->select('*')
                ->from('users')
                ->where('userrole',2)
                ->where('DAY(regdate)',$d)
                ->where('MONTH(regdate)',$m)
                ->where('YEAR(regdate)',$y)
                ->get();

  $count_row = $query->num_rows();
  return $count_row;
}

public function count_all_month_user()
  {
  $m = date('m'); $y = date('Y');

  $query = $this->db->select('*')
                ->from('users')
                ->where('userrole',2)
                ->where('MONTH(regdate)',$m)
                ->where('YEAR(regdate)',$y)
                ->get();

  $count_row = $query->num_rows();
  return $count_row;
}

public function graph_data_point()
  {
  $date_arr = $this->getLastNDays(7, 'Y-m-d');
  $dataPoints = array();

  for($i = 0; $i < 7; $i++)
    {
    array_push($dataPoints, array("y" => $this->get_today_sale(preg_replace('/[^A-Za-z0-9\-]/','',$date_arr[$i])),"label" => preg_replace('/[^A-Za-z0-9\-]/','',$date_arr[$i])));
    }

    return $dataPoints;
}

public function get_today_sale($date)
  {
  if($_SESSION['role'] == 2)
    {
    $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('sales')
                  ->where('saDate',$date)
                  ->get()
                  ->row();
    }
  else
    {
    $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('sales')
                  ->where('saDate',$date)
                  ->where('regby',$_SESSION['uid'])
                  ->get()
                  ->row();
    }
  if($query->total)
    {
    return $query->total;
    }
  else
    {
    $dt = 0;
    return $dt;
    }
}

public function getLastNDays($days, $format = 'd-m')
  {
  $m = date("m"); $de= date("d"); $y= date("Y");
  $dateArray = array();
  for($i=0; $i<=$days-1; $i++)
    {
    $dateArray[] = '"'.date($format, mktime(0,0,0,$m,($de-$i),$y)).'"'; 
    }
  return array_reverse($dateArray);
}

public function get_page_and_function()
  {
  $query = $this->db->select('
              tbl_page_functions.pfunc_id,
              tbl_page_functions.pageid,
              tbl_page_functions.fcname,
              tbl_pages.pageid,
              tbl_pages.master_page,
              tbl_pages.cname,
              tbl_master_page_title.master_id,
              tbl_master_page_title.c_master_title')
            ->from('tbl_pages')
            ->join('tbl_master_page_title','tbl_master_page_title.master_id = tbl_pages.master_page','left')
            ->join('tbl_page_functions','tbl_page_functions.pageid = tbl_pages.pageid','left')
            ->get()
            ->result();
  return $query;
}

public function saveNewMaster_data($data)
  {
  $column = $data['master_title'] ;
  $table = 'tbl_user_m_permission';

  $fields = array(
    'preferences' => array('type' => 'INT','constraint' => 5 )
      );

  $fields2 = array(
    'preferences' => array(
      'name' => $column ,
      'type' => 'INT',
      'constraint' => 5
        ),
      );
    // $add = mysql_query("ALTER TABLE $table ADD $column INT( 1 ) NOT NULL");
  $this->load->dbforge();
  $this->dbforge->add_column('tbl_user_m_permission',$fields);

  $this->load->dbforge();
  $add = $this->dbforge->modify_column('tbl_user_m_permission',$fields2);
  // var_dump($add); exit();
  return $this->db->insert('tbl_master_page_title', $data); 
}

public function saveNewPage_data($data)
  {
  $column = $data['pagename'] ;
  $table = 'tbl_user_p_permission';

  $fields = array(
    'preferences' => array('type' => 'INT','constraint' => 5 )
      );

  $fields2 = array(
    'preferences' => array(
      'name' => $column,
      'type' => 'INT',
      'constraint' => 5
        ),
      );
    // $add = mysql_query("ALTER TABLE $table ADD $column INT( 1 ) NOT NULL");
  $this->load->dbforge();
  $this->dbforge->add_column('tbl_user_p_permission',$fields);

  $this->load->dbforge();
  $add = $this->dbforge->modify_column('tbl_user_p_permission',$fields2);
    // var_dump($add); exit();
  return $this->db->insert('tbl_pages', $data); 
}

public function saveNewPageFunction_data($data)
  {
  $column = $data['pfunc_name'] ;
  $table = 'tbl_user_f_permission';

  $fields = array(
    'preferences' => array('type' => 'INT','constraint' => 5 )
      );

  $fields2 = array(
    'preferences' => array(
      'name' => $column,
      'type' => 'INT',
      'constraint' => 5
        ),
      );
    // $add = mysql_query("ALTER TABLE $table ADD $column INT( 1 ) NOT NULL");
  $this->load->dbforge();
  $this->dbforge->add_column('tbl_user_f_permission',$fields);

  $this->load->dbforge();
  $add = $this->dbforge->modify_column('tbl_user_f_permission', $fields2);
    // var_dump($add); exit();
  return $this->db->insert('tbl_page_functions',$data); 
}

public function get_page_data_by_master($id)
  {
  $query = $this->db->select('*')
            ->from('tbl_pages')
            ->where('master_page',$id)
            ->get()
            ->result();
  return $query;
}

public function get_user_permission_data()
  {
  $emp = $this->db->select('compid')
                ->from('tbl_user_m_permission')
                ->get()
                ->result_array();
  //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['compid'];
    },$emp);

  if ($emp_id == null) {
    $emp_id = 0;
    }

  $emps = $this->db->select('compid,name,compname')
                ->from('users')
                ->where_not_in('compid',$emp_id)
                ->where('userrole',2)
                ->get()
                ->result();
  return $emps;
}

public function total_sales_product()
  {
  $query = $this->db->select("
                        SUM(sale_product.quantity) as tq,
                        SUM(sale_product.tprice) as ta,
                        sale_product.pid,
                        sales.compid,
                        sales.saDate")
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->group_by('pid')
                    ->get()
                    ->result();
  return $query;
}

public function total_dsales_product($sdate,$edate)
  {
  $query = $this->db->select("
                        SUM(sale_product.quantity) as tq,
                        SUM(sale_product.tprice) as ta,
                        sale_product.pid,
                        sales.compid,
                        sales.saDate")
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->group_by('pid')
                    ->where('saDate >=', $sdate)
                    ->where('saDate <=', $edate)
                    ->get()
                    ->result();
  return $query;
}

public function total_msales_product($month,$year)
  {
  $query = $this->db->select("
                        SUM(sale_product.quantity) as tq,
                        SUM(sale_product.tprice) as ta,
                        sale_product.pid,
                        sales.compid,
                        sales.saDate")
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->group_by('pid')
                    ->where('MONTH(saDate)',$month)
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();
  return $query;
}

public function total_ysales_product($year)
  {
  $query = $this->db->select("
                        SUM(sale_product.quantity) as tq,
                        SUM(sale_product.tprice) as ta,
                        sale_product.pid,
                        sales.compid,
                        sales.saDate")
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->group_by('pid')
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();
  return $query;
}

public function get_help_reply_data($id)
  {
  $query = $this->db->select("help_support_reply.reply,users.name")
                    ->from('help_support_reply')
                    ->join('users','users.uid = help_support_reply.regby','left')
                    ->where('hp_id',$id)
                    ->get()
                    ->result();
  return $query;
}

public function get_user_notice_data($id)
  {
  $query = $this->db->select('*')
                  ->from('notice')
                  ->where('nid',$id)
                  ->get()
                  ->row();
  return $query; 
}

public function today_sales($cid)
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tAmount`) as total,SUM(`pAmount`) as ptotal")
                  ->FROM('sales')
                  ->where('compid',$cid)
                  ->where('saDate',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_purchases($cid)
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tAmount`) as total,SUM(`pAmount`) as ptotal")
                  ->FROM('purchase')
                  ->where('compid',$cid)
                  ->where('puDate',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_emp_payments($cid)
  {
  $d = date('d');
  $m = date('m');
  $y = date('Y');
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$cid)
                  ->where('DAY(regdate)',$d)
                  ->where('MONTH(regdate)',$m)
                  ->where('YEAR(regdate)',$y)
                  ->get()
                  ->row();
  return $query;  
}

public function today_returns($cid)
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('compid',$cid)
                  ->where('srDate',$date)
                  ->get()
                  ->row();
  return $query;  
}

public function today_cvouchers($cid)
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->where('compid',$cid)
                  ->WHERE('vuType','Credit Voucher')
                  ->where('vuDate',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function today_dvouchers($cid)
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->where('compid',$cid)
                  ->WHERE('vuType','Debit Voucher')
                  ->where('vuDate',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function today_svouchers($cid)
  {
  $date = date('Y-m-d');
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->where('compid',$cid)
                  ->WHERE('vuType','Supplier Pay')
                  ->where('vuDate',$date)
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

// public function get_mall_emp_payments_data($month,$year)
//     {
//     $query = $this->db->select('*')
//                     ->from('employee_payment')
//                     ->where('compid',$_SESSION['compid'])
//                     ->where('MONTH(regdate)',$month)
//                     ->where('YEAR(regdate)',$year)
//                     ->get()
//                     ->result();
//     return $query; 
// }

// public function get_mall_returns_data($month,$year)
//     {
//     $query = $this->db->select('*')
//                     ->from('returns')
//                     ->where('compid',$_SESSION['compid'])
//                     ->where('MONTH(returnDate)',$month)
//                     ->where('YEAR(returnDate)',$year)
//                     ->get()
//                     ->result();
//     return $query; 
// }

// public function get_mall_vouchers_data($month,$year)
//     {
//     $query = $this->db->select('*')
//                     ->from('vaucher')
//                     ->where('compid',$_SESSION['compid'])
//                     ->where('MONTH(voucherdate)',$month)
//                     ->where('YEAR(voucherdate)',$year)
//                     ->get()
//                     ->result();
//     return $query; 
// }

// public function get_yall_emp_payments_data($year)
//     {
//     $query = $this->db->select('*')
//                     ->from('employee_payment')
//                     //->where('company',$_SESSION['company'])
//                     ->where('YEAR(regdate)',$year)
//                     ->get()
//                     ->result();
//     return $query; 
// }


public function cash_sales_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('accountType','Cash')
                  ->get()
                  ->row();
  return $query;  
}

public function cash_purchases_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('accountType','Cash')
                  ->get()
                  ->row();
  return $query;  
}

public function cash_cvoucher_amount()
  {
  $query = $this->db->select("SUM(`tcAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('accountType','Cash')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function cash_dvoucher_amount()
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('accountType','Cash')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function cash_svoucher_amount()
  {
  $query = $this->db->select("SUM(`tdAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('accountType','Cash')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function cash_emp_payments_amount()
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$_SESSION['compid'])
                  ->where('accountType','Cash')
                  ->get()
                  ->row();
  return $query;  
}

public function cash_returns_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('accountType','Cash')
                  ->get()
                  ->row();
  return $query;  
}

public function bank_sales_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('accountType','Bank')
                  ->get()
                  ->row();
  return $query;  
}

public function bank_purchases_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('accountType','Bank')
                  ->get()
                  ->row();
  return $query;  
}

public function bank_cvoucher_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('accountType','Bank')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function bank_dvoucher_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('accountType','Bank')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function bank_svoucher_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('accountType','Bank')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function bank_emp_payments_amount()
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$_SESSION['compid'])
                  ->where('accountType','Bank')
                  ->get()
                  ->row();
  return $query;  
}

public function bank_returns_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('accountType','Bank')
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_sales_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('accountType','Mobile')
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_purchases_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('purchase')
                  ->where('accountType','Mobile')
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_cvoucher_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Credit Voucher')
                  ->where('accountType','Mobile')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_dvoucher_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Debit Voucher')
                  ->where('accountType','Mobile')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_svoucher_amount()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->WHERE('vuType','Supplier Pay')
                  ->where('accountType','Mobile')
                  ->where('status',1)
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_emp_payments_amount()
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('compid',$_SESSION['compid'])
                  ->where('accountType','Mobile')
                  ->get()
                  ->row();
  return $query;  
}

public function mobile_returns_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('accountType','Mobile')
                  ->get()
                  ->row();
  return $query;  
}

public function get_salary_emp($id,$id2)
  {
  $emp = $this->db->select('empid')
                ->from('employee_payment')
                ->where('year',$id)
                ->where('month',$id2)
                ->where('compid',$_SESSION['compid'])
                ->get()
                ->result_array();
  //var_dump($emp); exit();
  $emp_id = array_map (function($value)
    {
    return $value['empid'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $emps = $this->db->select('
                    employees.employeeID,
                    employees.employeeName,
                    employees.joiningDate,
                    employees.salary,
                    department.dept_name')
                ->from('employees')
                ->join('department','department.dpt_id = employees.dpt_id','left')
                ->where_not_in('employees.employeeID',$emp_id)
                ->where('employees.compid',$_SESSION['compid'])
                ->get()
                ->result();
  return $emps;
}

public function company_profile_details()
  {
  $query = $this->db->select('*')
              ->from('com_profile')
              ->where('com_pid',1)
              ->get()
              ->row();
  return $query;  
}

public function get_order_track_data($oid)
  {
  $query = $this->db->select('order.*,customers.customerName,customers.mobile,customers.email,customers.address')
              ->from('order')
              ->join('customers','customers.customerID = order.custid','left')
              ->where('oCode',$oid)
              ->get()
              ->row();
  return $query;  
}

public function get_morder_track_data($oid)
  {
  $query = $this->db->select('order.*,customers.customerName,customers.mobile,customers.email,customers.address')
              ->from('order')
              ->join('customers','customers.customerID = order.custid','left')
              ->where_in('customers.mobile',$oid)
              ->get()
              ->result();
  return $query;  
}

public function sales_fetch_data()
  {
  $query = $this->db->select('sales.*,customers.custName,customers.custMobile,customers.custEmail,customers.custAddress,users.name,users.mobile as umobile')
              ->from('sales')
              ->join('customers','customers.custid = sales.custid','left')
              ->join('users','users.uid = sales.regby','left')
              ->get()
              ->result();
  return $query;  
}

public function user_dorder_ledger($uid,$sdate,$edate)
  {
  if($uid == 'All')
    {
    $query = $this->db->select('
                        order.*,
                        customers.customerName,
                        customers.mobile,
                        customers.address')
                ->from('order')
                ->join('customers','customers.customerID = order.custid','left')
                ->where('oDate >=',$sdate)
                ->where('oDate <=',$edate)
                ->get()
                ->result();
      }
    else
      {
      $query = $this->db->select('
                        order.*,
                        customers.customerName,
                        customers.mobile,
                        customers.address')
                ->from('order')
                ->join('customers','customers.customerID = order.custid','left')
                ->where('oDate >=',$sdate)
                ->where('oDate <=',$edate)
                ->where('order.regby',$uid)
                ->get()
                ->result();
      }
  return $query;  
}

public function user_morder_ledger($uid,$month,$year)
  {
  if($uid == 'All')
    {
    $query = $this->db->select('
                        order.*,
                        customers.customerName,
                        customers.mobile,
                        customers.address')
                ->from('order')
                ->join('customers','customers.customerID = order.custid','left')
                ->where('MONTH(oDate)',$month)
                ->where('YEAR(oDate)',$year)
                ->get()
                ->result();
      }
    else
      {
      $query = $this->db->select('
                        order.*,
                        customers.customerName,
                        customers.mobile,
                        customers.address')
                ->from('order')
                ->join('customers','customers.customerID = order.custid','left')
                ->where('MONTH(oDate)',$month)
                ->where('YEAR(oDate)',$year)
                ->where('order.regby',$uid)
                ->get()
                ->result();
      }
  return $query;  
}

public function user_yorder_ledger($uid,$year)
  {
  if($uid == 'All')
    {
    $query = $this->db->select('
                        order.*,
                        customers.customerName,
                        customers.mobile,
                        customers.address')
                ->from('order')
                ->join('customers','customers.customerID = order.custid','left')
                ->where('YEAR(oDate)',$year)
                ->get()
                ->result();
      }
    else
      {
      $query = $this->db->select('
                        order.*,
                        customers.customerName,
                        customers.mobile,
                        customers.address')
                ->from('order')
                ->join('customers','customers.customerID = order.custid','left')
                ->where('YEAR(oDate)',$year)
                ->where('order.regby',$uid)
                ->get()
                ->result();
      }
  return $query;  
}

public function user_aorder_ledger($uid)
  {
  $query = $this->db->select('
                    order.*,
                    customers.customerName,
                    customers.mobile,
                    customers.address')
            ->from('order')
            ->join('customers','customers.customerID = order.custid','left')
            ->where('order.regby',$uid)
            ->get()
            ->result();
  return $query;  
}

public function sales_adata()
  {
  $query = $this->db->select('*')
                  ->from('sales')
                  ->get()
                  ->result();
  return $query;  
}

public function sales_ddata($sdate,$edate)
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('saDate >=',$sdate)
                    ->where('saDate <=',$edate)
                    ->get()
                    ->result();
  return $query;  
}

public function sales_mdata($month,$year)
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('MONTH(saDate)',$month)
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();
  return $query;  
}

public function sales_ydata($year)
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function sales_due_adata()
  {
  $query = $this->db->select('sales.*,customers.custName,customers.custMobile,')
                  ->from('sales')
                  ->join('customers','customers.custid = sales.custid','left')
                  ->where('tAmount > pAmount')
                  ->get()
                  ->result();
  return $query;  
}

public function purchase_mdue_data($month,$year)
  {
  $query = $this->db->select('SUM(purchase.dAmount) as total')
                  ->from('purchase')
                  ->where('tAmount > pAmount')
                  ->where('MONTH(puDate)',$month)
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function sales_due_ddata($sdate,$edate)
  {
  $query = $this->db->select('sales.*,customers.custName,customers.custMobile,')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('tAmount > pAmount')
                    ->where('saDate >=',$sdate)
                    ->where('saDate <=',$edate)
                    ->get()
                    ->result();
  return $query;  
}

public function sales_due_mdata($month,$year)
  {
  $query = $this->db->select('sales.*,customers.custName,customers.custMobile,')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('tAmount > pAmount')
                    ->where('MONTH(saDate)',$month)
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();
  return $query;  
}

public function sales_due_ydata($year)
  {
  $query = $this->db->select('sales.*,customers.custName,customers.custMobile,')
                    ->from('sales')
                    ->join('customers','customers.custid = sales.custid','left')
                    ->where('tAmount > pAmount')
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_purchase_data()
  {
  $query = $this->db->select('*')
                    ->from('purchase')
                    ->where('accountType','Bank')
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_sale_data()
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('accountType','Bank')
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_sreturn_data()
  {
  $query = $this->db->select('*')
                    ->from('returns')
                    ->where('accountType','Bank')
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_preturn_data()
  {
  $query = $this->db->select('*')
                    ->from('preturns')
                    ->where('accountType','Bank')
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_voucher_data()
  {
  $query = $this->db->select('*')
                    ->from('vaucher')
                    ->where('accountType','Bank')
                    ->where('status',1)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_dpurchase_data($sdate,$edate)
  {
  $query = $this->db->select('*')
                    ->from('purchase')
                    ->where('accountType','Bank')
                    ->where('puDate >=',$sdate)
                    ->where('puDate <=',$edate)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_dsale_data($sdate,$edate)
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('accountType','Bank')
                    ->where('saDate >=',$sdate)
                    ->where('saDate <=',$edate)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_dsreturn_data($sdate,$edate)
  {
  $query = $this->db->select('*')
                    ->from('returns')
                    ->where('accountType','Bank')
                    ->where('srDate >=',$sdate)
                    ->where('srDate <=',$edate)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_dpreturn_data($sdate,$edate)
  {
  $query = $this->db->select('*')
                    ->from('preturns')
                    ->where('accountType','Bank')
                    ->where('prDate >=',$sdate)
                    ->where('prDate <=',$edate)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_dvoucher_data($sdate,$edate)
  {
  $query = $this->db->select('*')
                    ->from('vaucher')
                    ->where('accountType','Bank')
                    ->where('vuDate >=',$sdate)
                    ->where('vuDate <=',$edate)
                    ->where('status',1)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_mpurchase_data($month,$year)
  {
  $query = $this->db->select('*')
                    ->from('purchase')
                    ->where('accountType','Bank')
                    ->where('MONTH(puDate)',$month)
                    ->where('YEAR(puDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_msale_data($month,$year)
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('accountType','Bank')
                    ->where('MONTH(saDate)',$month)
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_msreturn_data($month,$year)
  {
  $query = $this->db->select('*')
                    ->from('returns')
                    ->where('accountType','Bank')
                    ->where('MONTH(srDate)',$month)
                    ->where('YEAR(srDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_mpreturn_data($month,$year)
  {
  $query = $this->db->select('*')
                    ->from('preturns')
                    ->where('accountType','Bank')
                    ->where('MONTH(prDate)',$month)
                    ->where('YEAR(prDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_mvoucher_data($month,$year)
  {
  $query = $this->db->select('*')
                    ->from('vaucher')
                    ->where('accountType','Bank')
                    ->where('MONTH(vuDate)',$month)
                    ->where('YEAR(vuDate)',$year)
                    ->where('status',1)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_ypurchase_data($year)
  {
  $query = $this->db->select('*')
                    ->from('purchase')
                    ->where('accountType','Bank')
                    ->where('YEAR(puDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_ysale_data($year)
  {
  $query = $this->db->select('*')
                    ->from('sales')
                    ->where('accountType','Bank')
                    ->where('YEAR(saDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_ysreturn_data($year)
  {
  $query = $this->db->select('*')
                    ->from('returns')
                    ->where('accountType','Bank')
                    ->where('YEAR(srDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_ypreturn_data($year)
  {
  $query = $this->db->select('*')
                    ->from('preturns')
                    ->where('accountType','Bank')
                    ->where('YEAR(prDate)',$year)
                    ->get()
                    ->result();

  return $query;  
}

public function get_bank_yvoucher_data($year)
  {
  $query = $this->db->select('*')
                    ->from('vaucher')
                    ->where('accountType','Bank')
                    ->where('YEAR(vuDate)',$year)
                    ->where('status',1)
                    ->get()
                    ->result();

  return $query;  
}

// public function get_product_stock_data()
//   {
//   $query = $this->db->select('stock.*,products.*')
//                 ->from('stock')
//                 ->join('products','products.pid = stock.pid','left')
//                 ->where('totalPices > 0')
//                 ->get()
//                 ->result();
//   return $query;  
// }

public function get_dproduct_sstock_data()
  {
  $query = $this->db->select('stock.*,products.pName,products.pCode,products.pprice,products.sprice')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('dtquantity > 0')
                ->get()
                ->result();
  return $query;  
}

public function damage_product_data()
  {
  $query = $this->db->select('stock.*,products.pName,products.pCode')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('dtquantity > 0')
                ->get()
                ->result();
  return $query;  
}

public function count_total_order()
  {
  $query = $this->db->select('*')
                ->from('order')
                ->get();

  $count_row = $query->num_rows();

  if($count_row)
    {
    return $count_row;
    }
  else
    {
    return 0;
    }
}

public function count_total_porder()
  {
  $query = $this->db->select('*')
                ->from('order')
                ->where('status',1)
                ->get();

  $count_row = $query->num_rows();

  if($count_row)
    {
    return $count_row;
    }
  else
    {
    return 0;
    }
}

public function count_total_corder()
  {
  $query = $this->db->select('*')
                ->from('order')
                ->where('status',5)
                ->get();

  $count_row = $query->num_rows();

  if($count_row)
    {
    return $count_row;
    }
  else
    {
    return 0;
    }
}

public function count_total_sorder()
  {
  $query = $this->db->select('*')
                ->from('order')
                ->where('status',2)
                ->get();

  $count_row = $query->num_rows();

  if($count_row)
    {
    return $count_row;
    }
  else
    {
    return 0;
    }
}

public function sales_due_payment_data()
  {
  $query = $this->db->select('sales_payment.*,sales.saleID,customers.customerName')
                ->from('sales_payment')
                ->join('sales','sales.saleID = sales_payment.saleID')
                ->join('customers','customers.customerID = sales.customerID','left')
                ->get()
                ->result();
  return $query; 
}

public function sales_due_dpayment_data($sdate,$edate)
  {
  $query = $this->db->select('sales_payment.*,sales.saleID,customers.customerName')
                ->from('sales_payment')
                ->join('sales','sales.saleID = sales_payment.saleID')
                ->join('customers','customers.customerID = sales.customerID','left')
                ->where('DATE(sales_payment.regdate) >=',$sdate)
                ->where('DATE(sales_payment.regdate) <=',$edate)
                ->get()
                ->result();
  return $query; 
}

public function sales_due_mpayment_data($month,$year)
  {
  $query = $this->db->select('sales_payment.*,sales.saleID,customers.customerName')
                ->from('sales_payment')
                ->join('sales','sales.saleID = sales_payment.saleID')
                ->join('customers','customers.customerID = sales.customerID','left')
                ->where('MONTH(sales_payment.regdate)',$month)
                ->where('YEAR(sales_payment.regdate)',$year)
                ->get()
                ->result();
  return $query; 
}

public function sales_due_ypayment_data($year)
  {
  $query = $this->db->select('sales_payment.*,sales.saleID,customers.customerName')
                ->from('sales_payment')
                ->join('sales','sales.saleID = sales_payment.saleID')
                ->join('customers','customers.customerID = sales.customerID','left')
                ->where('YEAR(sales_payment.regdate)',$year)
                ->get()
                ->result();
  return $query; 
}

public function get_transfer_account_data()
  {
  $query = $this->db->select('*')
                ->from('transfer_account')
                ->get()
                ->result();
  return $query; 
}

public function get_dtransfer_account_data($sdate,$edate)
  {
  $query = $this->db->select('*')
                ->from('transfer_account')
                ->where('DATE(regdate) >=',$sdate)
                ->where('DATE(regdate) <=',$edate)
                ->get()
                ->result();
  return $query; 
}

public function get_mtransfer_account_data($month,$year)
  {
  $query = $this->db->select('*')
                ->from('transfer_account')
                ->where('MONTH(regdate)',$month)
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result();
  return $query; 
}

public function get_ytransfer_account_data($year)
  {
  $query = $this->db->select('*')
                ->from('transfer_account')
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result();
  return $query; 
}

public function get_cost_report_data()
  {
  $query = $this->db->select('vaucher.*,cost_type.ctName')
                ->from('vaucher')
                ->join('cost_type','cost_type.ctid = vaucher.ctid','left')
                ->where('vaucher.vuType','Debit Voucher')
                ->get()
                ->result();
  return $query; 
}

public function get_dcost_report_data($sdate,$edate,$vtype)
  {
  $query = $this->db->select('vaucher.*,cost_type.ctName')
                ->from('vaucher')
                ->join('cost_type','cost_type.ctid = vaucher.ctid','left')
                ->where('vaucher.vuType','Debit Voucher')
                ->where('DATE(vuDate) >=',$sdate)
                ->where('DATE(vuDate) <=',$edate)
                ->where('vaucher.ctid',$vtype)
                ->get()
                ->result();
  return $query; 
}

public function get_mcost_report_data($month,$year,$vtype)
  {
  $query = $this->db->select('vaucher.*,cost_type.ctName')
                ->from('vaucher')
                ->join('cost_type','cost_type.ctid = vaucher.ctid','left')
                ->where('vaucher.vuType','Debit Voucher')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('vaucher.ctid',$vtype)
                ->get()
                ->result();
  return $query; 
}

public function get_ycost_report_data($year,$vtype)
  {
  $query = $this->db->select('vaucher.*,cost_type.ctName')
                ->from('vaucher')
                ->join('cost_type','cost_type.ctid = vaucher.ctid','left')
                ->where('vaucher.vuType','Debit Voucher')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('vaucher.ctid',$vtype)
                ->get()
                ->result();
  return $query; 
}

public function get_sales_emi_payment($id)
  {
  $query = $this->db->select('*')
              ->from('sales')
              ->where('said',$id)
              ->get()
              ->row();
  return $query; 
}

public function account_type_data($id)
  {
  $catid = $this->db->select('catid')
                    ->from('chart_account')
                    ->where('ca_id',$id)
                    ->get()
                    ->row();

  $query = $this->db->select('cat_id,caType')
                    ->from('chart_atype')
                    ->where('catid',$catid->catid)
                    ->get()
                    ->result();

  return $query;  
}

public function get_ledgers_data()
  {
  $query = $this->db->select("sub_AType.*")
                ->from('sub_AType')
                ->get()
                ->result();
  return $query;  
}
public function get_head_data()
  {
  $query = $this->db->select("caccount_type.catName, caccount_type.catid")
                ->from('caccount_type')
                ->get()
                ->result();
  return $query;  
}
public function get_equity_data()
  {
  $query = $this->db->select("chart_account.*,users.name")
                ->from('chart_account')
                ->join('users','users.uid = chart_account.regby','left')
                ->where('chart_account.catid',3)
                ->where('chart_account.caamount >',0)
                ->get()
                ->result();
  return $query;  
}

public function get_bank_data()
  {
  $query = $this->db->select("*")
                ->from('bankaccount')
                ->get()
                ->result();
  return $query;  
}

public function get_cash_data()
  {
  $query = $this->db->select("*")
                ->from('cash')
                ->get()
                ->result();
  return $query;  
}

public function get_mobile_data()
  {
  $query = $this->db->select("*")
                ->from('mobileaccount')
                ->get()
                ->result();
  return $query;  
}

public function get_sale_due_data()
  {
  $payment = $this->db->select('SUM(pAmount) as total')
                  ->from('sales_payment')
                  ->get()
                  ->row();

  $purchase = $this->db->select('dAmount')
                  ->from('sales')
                  ->get()
                  ->row();
  if($purchase && $payment)
    {
    $query = $purchase->dAmount - $payment->total;
    }
  else if($purchase)
    {
    $query = $payment->total;
    }
  else
    {
    $query = 0;
    }
    
  return $query;
}

public function get_assets_data()
  {
  $query = $this->db->select("chart_account.*,chart_atype.caType")
                ->from('chart_account')
                ->join('chart_atype','chart_atype.cat_id = chart_account.catype','left')
                ->where('chart_account.catid',1)
                ->where('chart_account.caamount >',0)
                ->get()
                ->result();
  return $query;  
}

public function get_purchse_due_data()
  {
  $payment = $this->db->select('SUM(pAmount) as total')
                  ->from('purchase_payment')
                  ->get()
                  ->row();

  $purchase = $this->db->select('dAmount')
              ->from('purchase')
              ->get()
              ->row();
  if($purchase && $payment)
    {
    $query = $purchase->dAmount - $payment->total;
    }
  else if($purchase)
    {
    $query = $payment->total;
    }
  else
    {
    $query = 0;
    }
  return $query; 
}

public function get_liability_data()
  {
  $query = $this->db->select("chart_account.*,chart_atype.caType")
                ->from('chart_account')
                ->join('chart_atype','chart_atype.cat_id = chart_account.catype','left')
                ->where('chart_account.catid',2)
                ->where('chart_account.caamount >',0)
                ->get()
                ->result();
  return $query;  
}

public function get_expense_data()
  {
  $query = $this->db->select("chart_account.*,chart_atype.caType")
                ->from('chart_account')
                ->join('chart_atype','chart_atype.cat_id = chart_account.catype','left')
                ->where('chart_account.catid',5)
                ->where('chart_account.caamount >',0)
                ->get()
                ->result();
  return $query;  
}

public function get_spurchase_data($sid)
  {
  $query = $this->db->select('*')
              ->from('purchase')
              ->where('supid',$sid)
              ->get()
              ->result();

  return $query;  
}

// public function get_svoucher_data($sid)
//   {
//   $query = $this->db->select('*')
//               ->from('vaucher')
//               ->where('supid',$sid)
//               ->get()
//               ->result();

//   return $query;  
// }

public function get_sales_is_data()
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('sales')
                  ->get()
                  ->row();
  return $query;  
}

public function get_purchase_is_data()
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->get()
                  ->row();
  return $query;  
}

public function get_empp_is_data()
  {
  $query = $this->db->select("sum(salary) as total")
                  ->FROM('employee_payment')
                  ->get()
                  ->row();
  return $query;  
}

public function get_return_is_data()
  {
  $query = $this->db->select("sum(pAmount) as total")
                  ->FROM('returns')
                  ->get()
                  ->row();
  return $query;  
}

public function get_sales_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('sales')
                  ->where('saDate >=', $sdate)
                  ->where('saDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_purchase_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->where('puDate >=', $sdate)
                  ->where('puDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_empp_dis_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                  ->FROM('employee_payment')
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function get_return_dis_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->where('srDate >=', $sdate)
                  ->where('srDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function get_sales_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('sales')
                  ->where('MONTH(saDate)',$month)
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_purchase_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->where('MONTH(puDate)',$month)
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_empp_mis_data($month,$year)
  {
  $query = $this->db->select("*")
                  ->FROM('employee_payment')
                  ->where('month',$month)
                  ->where('year',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function get_return_mis_data($month,$year)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->where('MONTH(srDate)',$month)
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function get_sales_yis_data($year)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('sales')
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_purchase_yis_data($year)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_empp_yis_data($year)
  {
  $query = $this->db->select("*")
                  ->FROM('employee_payment')
                  ->where('year',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function get_return_yis_data($year)
  {
  $query = $this->db->select("*")
                  ->FROM('returns')
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function get_tasset_tb_data()
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',1)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tliability_tb_data()
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',2)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tequity_tb_data()
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',3)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tincome_tb_data()
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',4)
                  ->get()
                  ->row();
  return $query;  
}

public function get_texpense_tb_data()
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',5)
                  ->get()
                  ->row();
  return $query;  
}

public function get_expense_adata()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where('vuType','Debit Voucher')
                  ->get()
                  ->row();
  return $query;  
}

public function get_tsale_tb_data()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->get()
                  ->row();
  return $query;  
}

public function get_tcvoucher_tb_data()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where_not_in('vuType','Credit Voucher')
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpurchase_tb_data()
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpayment_tb_data()
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->get()
                  ->row();
  return $query;  
}

public function get_treturn_tb_data()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->get()
                  ->row();
  return $query;  
}

public function get_purchase_return_tb_data()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('preturns')
                  ->get()
                  ->row();
  return $query;  
}

public function get_tdvoucher_tb_data()
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where_not_in('vuType','Credit Voucher')
                  ->get()
                  ->row();
  return $query;  
}

public function get_tasset_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',1)
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tliability_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',2)
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tequity_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',3)
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tincome_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',4)
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_texpense_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',5)
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tsale_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('saDate >=', $sdate)
                  ->where('saDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tcvoucher_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where('vuType','Credit Voucher')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpurchase_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->where('puDate >=', $sdate)
                  ->where('puDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpayment_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('DATE(regdate) >=', $sdate)
                  ->where('DATE(regdate) <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_treturn_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('srDate >=', $sdate)
                  ->where('srDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tdvoucher_dtb_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where_not_in('vuType','Credit Voucher')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tasset_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',1)
                  ->where('MONTH(regdate)',$month)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tliability_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',2)
                  ->where('MONTH(regdate)',$month)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tequity_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',3)
                  ->where('MONTH(regdate)',$month)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tincome_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',4)
                  ->where('MONTH(regdate)',$month)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_texpense_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',5)
                  ->where('MONTH(regdate)',$month)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tsale_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('MONTH(saDate)',$month)
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tcvoucher_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where('vuType','Credit Voucher')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpurchase_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->where('MONTH(puDate)',$month)
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpayment_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('month',$month)
                  ->where('year',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_treturn_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('MONTH(srDate)',$month)
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tdvoucher_mtb_data($month,$year)
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where_not_in('vuType','Credit Voucher')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tasset_ytb_data($year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',1)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tliability_ytb_data($year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',2)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tequity_ytb_data($year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',3)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_closing_inventory_data()
  {
  $query = $this->db->select("(`tquantity`) as tquantity, (`pprice`) as tpprice")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->get()
                  ->result();
                  // var_dump($query); exit();
  return $query;  
}

public function get_tincome_ytb_data($year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',4)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_texpense_ytb_data($year)
  {
  $query = $this->db->select("SUM(`caamount`) as total")
                  ->FROM('chart_account')
                  ->where('catid',5)
                  ->where('YEAR(regdate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tsale_ytb_data($year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('sales')
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tcvoucher_ytb_data($year)
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where('vuType','Credit Voucher')
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpurchase_ytb_data($year)
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('purchase')
                  ->where('YEAR(puDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tpayment_ytb_data($year)
  {
  $query = $this->db->select("SUM(`salary`) as total")
                  ->FROM('employee_payment')
                  ->where('year',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_treturn_ytb_data($year)
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_tdvoucher_ytb_data($year)
  {
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('vaucher')
                  ->where_not_in('vuType','Credit Voucher')
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->row();
  return $query;  
}

public function get_asset_bs_data()
  {
  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',1)
                ->get()
                ->result();
  return $query;  
}

public function get_liability_bs_data()
  {
  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',2)
                ->get()
                ->result();
  return $query;  
}

public function get_equity_bs_data()
  {
  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',3)
                ->get()
                ->result();
  return $query;  
}

public function get_income_bs_data()
  {
  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',4)
                ->get()
                ->result();
  return $query;  
}

public function get_expense_bs_data()
  {
  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',5)
                ->get()
                ->result();
  return $query;  
}

public function get_sale_bs_data()
  {
  $query = $this->db->select("*")
                ->from('sales')
                ->get()
                ->result();
  return $query;  
}

public function get_cvoucher_bs_data()
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where('vuType','Credit Voucher')
                ->get()
                ->result();
  return $query;  
}

public function get_dvoucher_gl_data()
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where_not_in('vuType','Credit Voucher')
                ->get()
                ->result();
  return $query;  
}

public function get_purchase_bs_data()
  {
  $query = $this->db->select("*")
                ->from('purchase')
                ->get()
                ->result();
  return $query;  
}

public function get_payment_bs_data()
  {
  $query = $this->db->select("*")
                ->from('employee_payment')
                ->get()
                ->result();
  return $query;  
}

public function get_return_bs_data()
  {
  $query = $this->db->select("*")
                ->from('returns')
                ->get()
                ->result();
  return $query;  
}

public function get_dvoucher_bs_data()
  {
  $query = $this->db->select("sum(tAmount) as total")
                ->from('vaucher')
                ->where_not_in('vuType','Credit Voucher')
                ->get()
                ->row();
  return $query;  
}

public function get_asset_dbs_data($sdate,$edate)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('DATE(regdate) >=', $sdate)
                ->where('DATE(regdate) <=', $edate)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',1)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_liability_dbs_data($sdate,$edate)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('DATE(regdate) >=', $sdate)
                ->where('DATE(regdate) <=', $edate)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',2)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_equity_dbs_data($sdate,$edate)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('DATE(regdate) >=', $sdate)
                ->where('DATE(regdate) <=', $edate)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',3)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_income_dbs_data($sdate,$edate)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('DATE(regdate) >=', $sdate)
                ->where('DATE(regdate) <=', $edate)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',4)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_expense_dbs_data($sdate,$edate)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('DATE(regdate) >=', $sdate)
                ->where('DATE(regdate) <=', $edate)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',5)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_sale_dbs_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                ->from('sales')
                ->where('saDate >=', $sdate)
                ->where('saDate <=', $edate)
                ->get()
                ->result();
  return $query;  
}

public function get_cvoucher_dbs_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where('vuType','Credit Voucher')
                ->where('vuDate >=', $sdate)
                ->where('vuDate <=', $edate)
                ->get()
                ->result();
  return $query;  
}

public function get_purchase_dbs_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                ->from('purchase')
                ->where('puDate >=', $sdate)
                ->where('puDate <=', $edate)
                ->get()
                ->result();
  return $query;  
}

public function get_payment_dbs_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                ->from('employee_payment')
                ->where('DATE(regdate) >=', $sdate)
                ->where('DATE(regdate) <=', $edate)
                ->get()
                ->result();
  return $query;  
}

public function get_return_dbs_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                ->from('returns')
                ->where('srDate >=', $sdate)
                ->where('srDate <=', $edate)
                ->get()
                ->result();
  return $query;  
}

public function get_dvoucher_dbs_data($sdate,$edate)
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where_not_in('vuType','Credit Voucher')
                ->where('vuDate >=', $sdate)
                ->where('vuDate <=', $edate)
                ->get()
                ->result();
  return $query;  
}

public function get_asset_mbs_data($month,$year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('MONTH(regdate)',$month)
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',1)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_liability_mbs_data($month,$year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('MONTH(regdate)',$month)
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',2)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_equity_mbs_data($month,$year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('MONTH(regdate)',$month)
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',3)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_income_mbs_data($month,$year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('MONTH(regdate)',$month)
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',4)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_expense_mbs_data($month,$year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('MONTH(regdate)',$month)
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',5)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_sale_mbs_data($month,$year)
  {
  $query = $this->db->select("*")
                ->from('sales')
                ->where('MONTH(saDate)',$month)
                ->where('YEAR(saDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_cvoucher_mbs_data($month,$year)
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where('vuType','Credit Voucher')
                ->where('MONTH(vuDate)',$month)
                ->where('YEAR(vuDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_purchase_mbs_data($month,$year)
  {
  $query = $this->db->select("*")
                ->from('purchase')
                ->where('MONTH(puDate)',$month)
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_payment_mbs_data($month,$year)
  {
  $query = $this->db->select("*")
                ->from('employee_payment')
                ->where('month',$month)
                ->where('year',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_return_mbs_data($month,$year)
  {
  $query = $this->db->select("*")
                ->from('returns')
                ->where('MONTH(srDate)',$month)
                ->where('YEAR(srDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_dvoucher_mbs_data($month,$year)
  {
  $query = $this->db->select("sum(tAmount) as total")
                ->from('vaucher')
                ->where_not_in('vuType','Credit Voucher')
                ->where('MONTH(vuDate)',$month)
                ->where('YEAR(vuDate)',$year)
                ->get()
                ->row();
  return $query;  
}

public function get_asset_ybs_data($year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',1)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_liability_ybs_data($year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',2)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_equity_ybs_data($year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',3)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_income_ybs_data($year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',4)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_expense_ybs_data($year)
  {
  $emp = $this->db->select('catype')
                ->from('chart_account')
                ->where('YEAR(regdate)',$year)
                ->get()
                ->result_array();
    //var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['catype'];
    },$emp);

  if($emp_id == null)
    {
    $emp_id = 0;
    }

  $query = $this->db->select("*")
                ->from('chart_atype')
                ->where('catid',5)
                ->where_in('cat_id',$emp_id)
                ->get()
                ->result();
  return $query;  
}

public function get_sale_ybs_data($year)
  {
  $query = $this->db->select("*")
                ->from('sales')
                ->where('YEAR(saDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_cvoucher_ybs_data($year)
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where('vuType','Credit Voucher')
                ->where('YEAR(vuDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_purchase_ybs_data($year)
  {
  $query = $this->db->select("*")
                ->from('purchase')
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_payment_ybs_data($year)
  {
  $query = $this->db->select("*")
                ->from('employee_payment')
                ->where('year',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_return_ybs_data($year)
  {
  $query = $this->db->select("*")
                ->from('returns')
                ->where('YEAR(srDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_dvoucher_ybs_data($year)
  {
  $query = $this->db->select("*")
                ->from('vaucher')
                ->where_not_in('vuType','Credit Voucher')
                ->where('YEAR(vuDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_chart_accounting_data($id)
  {
  $query = $this->db->select("chart_account.*,chart_atype.*")
                ->from('chart_account')
                ->join('chart_atype','chart_atype.cat_id = chart_account.catype','left')
                ->where('ca_id',$id)
                ->get()
                ->row();

  return $query;  
}

public function get_sale_com_service_data()
  {
  $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                  ->from('service_sale')
                  ->join('customers','customers.custid = service_sale.custid','left')
                  ->where('service_sale.cAmount > 0')
                  ->get()
                  ->result();
  return $query;  
}

public function get_dsale_com_service_data($sdate,$edate,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('service_sale.ssDate >=',$sdate)
                    ->where('service_sale.ssDate <=',$edate)
                    ->where('service_sale.cAmount > 0')
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('service_sale.ssDate >=',$sdate)
                    ->where('service_sale.ssDate <=',$edate)
                    ->where('service_sale.empid',$custid)
                    ->where('service_sale.cAmount > 0')
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_msale_com_service_data($month,$year,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('MONTH(service_sale.ssDate)',$month)
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->where('service_sale.cAmount > 0')
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('MONTH(service_sale.ssDate)',$month)
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->where('service_sale.empid',$custid)
                    ->where('service_sale.cAmount > 0')
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_ysale_com_service_data($year,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->where('service_sale.cAmount > 0')
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->where('service_sale.empid',$custid)
                    ->where('service_sale.cAmount > 0')
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_cash_tb_data()
  {
  $query = $this->db->select("SUM(balance) as total")
                  ->FROM('cash')
                  ->get()
                  ->row();
  return $query;  
}

public function get_bank_tb_data()
  {
  $query = $this->db->select("SUM(`balance`) as total")
                  ->FROM('bankaccount')
                  ->get()
                  ->row();
  return $query;  
}

public function get_mobile_tb_data()
  {
  $query = $this->db->select("SUM(balance) as total")
                  ->FROM('mobileaccount')
                  ->get()
                  ->row();
  return $query;  
}

public function sales_due_data()
  {
  $query = $this->db->select('SUM(dAmount) as total')
                  ->from('sales')
                  ->get()
                  ->row();
  return $query;  
}

public function purchase_due_data()
  {
  $query = $this->db->select('SUM(dAmount) as total')
                  ->from('purchase')
                  ->get()
                  ->row();
  return $query;  
}

public function get_sale_tb_data()
  {
  $query = $this->db->select("SUM(pAmount) as total")
                  ->FROM('sales')
                  ->get()
                  ->row();
  return $query;  
}











public function get_balance_amount_data($atype,$aid)
  {
  $purchase = $this->db->select('SUM(pAmount) as total')
                    ->from('purchase')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->get()
                    ->row();
  if($purchase)
    {
    $tpua = $purchase->total;
    }
  else
    {
    $tpua = 0;
    }
  $sale = $this->db->select('SUM(pAmount) as total')
                    ->from('sales')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->get()
                    ->row();
  if($sale)
    {
    $tsaa = $sale->total;
    }
  else
    {
    $tsaa = 0;
    }
  $return = $this->db->select('SUM(pAmount) as total')
                    ->from('returns')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->get()
                    ->row();
  if($return)
    {
    $trta = $return->total;
    }
  else
    {
    $trta = 0;
    }
  $preturn = $this->db->select('SUM(pAmount) as total')
                    ->from('preturns')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->get()
                    ->row();
  if($preturn)
    {
    $tpra = $preturn->total;
    }
  else
    {
    $tpra = 0;
    }
  $service = $this->db->select('SUM(pAmount) as total')
                    ->from('service_sale')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->get()
                    ->row();
  if($service)
    {
    $tssa = $service->total;
    }
  else
    {
    $tssa = 0;
    }
  $cvt = ['5','7'];
  $cvoucher = $this->db->select('SUM(tcAmount) as total')
                    ->from('vaucher')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->where_in('vuType',$cvt)
                    ->get()
                    ->row();
  if($cvoucher)
    {
    $tcva = $cvoucher->total;
    }
  else
    {
    $tcva = 0;
    }
  $dvt = ['6','8'];
  $dvoucher = $this->db->select('SUM(tdAmount) as total')
                    ->from('vaucher')
                    ->where('accountType',$atype)
                    ->where('accountNo',$aid)
                    ->where_in('vuType',$dvt)
                    ->get()
                    ->row();
  if($dvoucher)
    {
    $tdva = $dvoucher->total;
    }
  else
    {
    $tdva = 0;
    }
  $tota = (($tsaa+$tssa+$tpra+$tcva)-($tpua+$trta+$tdva));
  return $tota;  
}

public function get_leave_type_data($id)
  {
  $query = $this->db->select("*")
                  ->from('leave_type')
                  ->where('ltid',$id)
                  ->get()
                  ->row();

  return $query;  
}

public function get_leave_days_total($id)
  {
  $query = $this->db->select('*')
                ->from('leave_limit')
                ->where('ltid',$id)
                ->where('empid',$_SESSION['uid'])
                ->get()
                ->row();
  if($query)
    {
    return $query;
    }
  else
    {
    $query = $this->db->select('
                          leaveDays as leave_left,
                          leaveDays as leave_limit')
                      ->from('leave_type')
                      ->where('ltid',$id)
                      ->get()
                      ->row();
    return $query;
    }
}

public function get_user_lapply_data($id)
  {
  $query = $this->db->select('leave_apply.*,leave_type.leaveType')
                ->from('leave_apply')
                ->join('leave_type','leave_type.ltid = leave_apply.ltid','left')
                ->where('laid',$id)
                ->get()
                ->row();
  
  return $query;
}

public function get_festival_bonus_data($id)
  {
  $query = $this->db->select("*")
                  ->from('festival_bonus')
                  ->where('fbid',$id)
                  ->get()
                  ->row();

  return $query;  
}

public function get_performance_bonus_data($id)
  {
  $query = $this->db->select("*")
                  ->from('prf_bonus')
                  ->where('pfid',$id)
                  ->get()
                  ->row();

  return $query;  
}

public function get_working_day_data($id)
  {
  $query = $this->db->select("*")
                  ->from('working_day')
                  ->where('wdid',$id)
                  ->get()
                  ->row();

  return $query;  
}

public function get_service_info_data($id)
  {
  $query = $this->db->select('*')
                ->from('service_info')
                ->where('siid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_sale_service_data()
  {
  $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                  ->from('service_sale')
                  ->join('customers','customers.custid = service_sale.custid','left')
                  ->get()
                  ->result();
  return $query;  
}

public function get_dsale_service_data($sdate,$edate,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('service_sale.ssDate >=',$sdate)
                    ->where('service_sale.ssDate <=',$edate)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('service_sale.ssDate >=',$sdate)
                    ->where('service_sale.ssDate <=',$edate)
                    ->where('service_sale.custid',$custid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_msale_service_data($month,$year,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('MONTH(service_sale.ssDate)',$month)
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('MONTH(service_sale.ssDate)',$month)
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->where('service_sale.custid',$custid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_ysale_service_data($year,$custid)
  {
  if($custid == 'All')
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          service_sale.*,
                          customers.custCode,
                          customers.custName,
                          customers.custMobile')
                    ->from('service_sale')
                    ->join('customers','customers.custid = service_sale.custid','left')
                    ->where('YEAR(service_sale.ssDate)',$year)
                    ->where('service_sale.custid',$custid)
                    ->get()
                    ->result();
    }
  return $query;  
}



}