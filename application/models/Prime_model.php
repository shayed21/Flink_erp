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
    if(array_key_exists('order_by_a', $other))
      {
      $this->db->order_by($other['order_by_a'], 'asc');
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

public function total_category()
  {
  $query = $this->db->select('*')
                ->from('categories')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}
public function total_scategory()
  {
  $query = $this->db->select('*')
                ->from('sub_category')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}
public function total_size()
  {
  $query = $this->db->select('*')
                ->from('book_size')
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

public function total_user_type()
  {
  $query = $this->db->select('*')
                ->from('access_lavels')
                ->where('ax_id >',2)
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_company()
  {
  $query = $this->db->select('*')
                ->from('company')
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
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
public function get_sub_category_data($id)
  {
  $query = $this->db->select('*')
                ->from('sub_category')
                ->where('scatid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_subcategory_data($id)
  {
  $query = $this->db->select('*')
                ->from('sub_category')
                ->where('catid',$id)
                ->get()
                ->result();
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

public function get_company_data($id)
  {
  $query = $this->db->select('*')
                ->from('company')
                ->where('compid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_warehouse_data($id)
  {
  $query = $this->db->select('*')
                ->from('com_profile')
                ->where('com_pid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_book_size_data($id)
  {
  $query = $this->db->select('*')
                ->from('book_size')
                ->where('bsid',$id)
                ->get()
                ->row();
  return $query;
}
public function get_vendor_data($id)
  {
  $query = $this->db->select('*')
                ->from('vendor')
                ->where('vid',$id)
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

public function get_dept_data($id)
  {
  $query = $this->db->select('*')
                ->from('department')
                ->where('dptid',$id)
                ->get()
                ->row();
  return $query;
}

public function get_des_data($id)
  {
  $query = $this->db->select('*')
                ->from('designation')
                ->where('dsId',$id)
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

public function get_emp_data($id)
  {
  $query = $this->db->select('*')
                  ->from('employees')
                  ->where('empid',$id)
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
                    ->where('status','Active')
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

public function get_chaild_account_data($id)
  {    
  $query = $this->db->select('
                        SUM(cAmount) as ctotal,
                        SUM(dAmount) as dtotal')
                    ->from('voucher_particular')
                    ->where('caid',$id)
                    ->where('catype ','L')
                    ->get()
                    ->row();
  return $query;  
}

public function get_credit_chart_account_data()
  {
  $status = ['3','4'];
  $query = $this->db->select('*')
              ->from('child_atype')
              ->where('status','Active')
              ->get()
              ->result();

  return $query;  
}

public function get_ledgers_chart_account_data()
  {
  $status = ['3','4'];
  $query = $this->db->select('*')
              ->from('sub_atype')
              ->where('status','Active')
              ->get()
              ->result();

  return $query;  
}

public function get_groups_chart_account_data()
  {
  $status = ['3','4'];
  $query = $this->db->select('*')
              ->from('major_atype')
              ->where('status','Active')
              ->get()
              ->result();

  return $query;  
}

public function get_contra_chart_account_data()
  {
  $status = ['3','37','38'];
  $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('satid',$status)
              ->where('status','Active')
              ->get()
              ->result();

  return $query;  
}

public function account_current_balance($atid)
  {
  $atype = substr($atid,0,1);
  $aid = substr($atid,1);
    //var_dump($atype); var_dump($aid); //exit();
                    
  if($atype == "L" || $atype == "C")
    {
    $catype = ["L","C"];
    $query = $this->db->select('SUM(cAmount) as ctotal,SUM(dAmount) as dtotal')
                    ->from('voucher_particular')
                    ->where('caid',$aid)
                    ->where_in('catype',$catype)
                    ->get()
                    ->row();
    //var_dump($atype); var_dump($aid); var_dump($query); 
    $account = $this->db->select('catid,chType,chBalance')
                    ->from('child_atype')
                    ->where('caid',$aid)
                    ->get()
                    ->row();
                    
    if($account->catid == 1 || $account->catid == 5)
      {
      if($account->chType == 1)
        {
        $amount = (($query->dtotal+$account->chBalance)-$query->ctotal);
        if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
        }
      else
        {
        $amount = ($query->dtotal-($query->ctotal+$account->chBalance));
        if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
        }
      }
    else
      {
      if($account->chType == 1)
        {
        $amount = (($query->ctotal+$account->chBalance)-$query->dtotal);
        if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
        }
      else
        {
        $amount = ($query->ctotal-($query->dtotal+$account->chBalance));
        if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
        }
      }
    //var_dump($amount); exit();
    }
  elseif($atype == 'M')
    {
    $query = $this->db->select('SUM(cAmount) as ctotal,SUM(dAmount) as dtotal')
                    ->from('voucher_particular')
                    ->where('caid',$aid)
                    ->where('catype','M')
                    ->get()
                    ->row();
    if($aid == 1 || $aid == 5)
      {
      $amount = ($query->dtotal-$query->ctotal);
      if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
      }
    else
      {
      $amount = ($query->ctotal-$query->dtotal);
      if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
      }
    }
  elseif($atype == 'G' || $atype == "S")
    {
    $catype = ["G","S"];
    $query = $this->db->select('SUM(cAmount) as ctotal,SUM(dAmount) as dtotal')
                    ->from('voucher_particular')
                    ->where('caid',$aid)
                    ->where_in('catype',$catype)
                    ->get()
                    ->row();
    
    $account = $this->db->select('catid')
                    ->from('sub_atype')
                    ->where('satid',$aid)
                    ->get()
                    ->row();
    if($account->catid == 1 || $account->catid == 5)
      {
      $amount = ($query->dtotal-$query->ctotal);
      if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
      }
    else
      {
      $amount = ($query->ctotal-$query->dtotal);
      if($amount < 0){
            $amount = abs($amount) . ' cr';
        }else{
            $amount = abs($amount). ' dr';
        }
      }
    }
  else
    {
    $amount = 0;
    if($amount < 0)
      {
      $amount = abs($amount) . ' cr';
      }
    else
      {
      $amount = abs($amount). ' dr';
      }
    }
  return $amount;  
}

public function get_journal_voucher_data()
  {
  $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                //->where('vuType',10)
                ->where('vstatus',1)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
  
  return $query;  
}

public function get_djournal_voucher_data($sdate,$edate,$vuType)
  {
  if($vuType == 'All')
    {
    $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('vuDate >=', $sdate)
                ->where('vuDate <=', $edate)
                //->where('vuType',10)
                ->where('vstatus',1)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
    }
  else
    {
    //var_dump($vuType); 
    $stype = substr($vuType,0,1);
    $catid = substr($vuType,1);
    //var_dump($stype); var_dump($catid); exit();
    $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('vuDate >=', $sdate)
                ->where('vuDate <=', $edate)
                //->where('vuType',10)
                ->where('vstatus',1)
                ->where('voucher_particular.catype',$stype)
                ->where('voucher_particular.caid',$catid)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
    }
  
  return $query;  
}

public function get_mjournal_voucher_data($month,$year,$vuType)
  {
  if($vuType == 'All')
    {
    $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('MONTH(vuDate)',$month)
                ->where('YEAR(vuDate)',$year)
                //->where('vuType',10)
                ->where('vstatus',1)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
    }
  else
    {
    //var_dump($vuType); 
    $stype = substr($vuType,0,1);
    $catid = substr($vuType,1);
    //var_dump($stype); var_dump($catid); exit();
    $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('MONTH(vuDate)',$month)
                ->where('YEAR(vuDate)',$year)
                //->where('vuType',10)
                ->where('vstatus',1)
                ->where('voucher_particular.catype',$stype)
                ->where('voucher_particular.caid',$catid)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
    }
  
  return $query;  
}

public function get_yjournal_voucher_data($year,$vuType)
  {
  if($vuType == 'All')
    {
    $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('YEAR(vuDate)',$year)
                //->where('vuType',10)
                ->where('vstatus',1)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
    }
  else
    {
    //var_dump($vuType); 
    $stype = substr($vuType,0,1);
    $catid = substr($vuType,1);
    //var_dump($stype); var_dump($catid); exit();
    $query = $this->db->distinct()
                ->select("vaucher.vuid,vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('YEAR(vuDate)',$year)
                //->where('vuType',10)
                ->where('vstatus',1)
                ->where('voucher_particular.catype',$stype)
                ->where('voucher_particular.caid',$catid)
                ->order_by('vaucher.vuid','DESC')
                ->get()
                ->result();
    }
  
  return $query;  
}

public function get_voucher_ledger_data()
  {
  $query = $this->db->select("*")
                ->from('voucher_particular')
                ->get()
                ->result();
  return $query;  
}

public function get_dvoucher_ledger_data($sdate,$edate,$vuType)
  {
  if($vuType == 'All')
    {
    $query = $this->db->select("voucher_particular.*,vaucher.*")
                ->from('voucher_particular')
                ->join('vaucher', 'vaucher.vuid = voucher_particular.vuid','left')
                ->where('DATE(vaucher.vuDate) >=', $sdate)
                ->where('DATE(vaucher.vuDate) <=', $edate)
                ->order_by('vaucher.vuDate','asc')
                ->get()
                ->result();
    }
  else
    {
    $stype = substr($vuType,0,1);
    $catid = substr($vuType,1);
    // var_dump($stype);exit();
    
    $query = $this->db->select("voucher_particular.*,vaucher.*")
                ->from('voucher_particular')
                ->join('vaucher', 'vaucher.vuid = voucher_particular.vuid','left')
                ->where('DATE(vaucher.vuDate) >=', $sdate)
                ->where('DATE(vaucher.vuDate) <=', $edate)
                ->where('voucher_particular.catype', $stype)
                ->where('voucher_particular.caid', $catid)
                ->order_by('vaucher.vuDate','asc')
                ->get()
                ->result();
    }
  return $query;  
}

public function get_mvoucher_ledger_data($month,$year,$vuType)
  {
  if($vuType == 'All')
    {
    $query = $this->db->select("voucher_particular.*,vaucher.*")
                ->from('voucher_particular')
                ->join('vaucher', 'vaucher.vuid = voucher_particular.vuid','left')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->order_by('vaucher.vuDate','asc')
                ->get()
                ->result();
    }
  else
    {
    $stype = substr($vuType,0,1);
    $catid = substr($vuType,1);
    
    $query = $this->db->select("voucher_particular.*,vaucher.*")
                ->from('voucher_particular')
                ->join('vaucher', 'vaucher.vuid = voucher_particular.vuid','left')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype', $stype)
                ->where('voucher_particular.caid', $catid)
                ->order_by('vaucher.vuDate','asc')
                ->get()
                ->result();
    }
  return $query;  
}

public function get_yvoucher_ledger_data($year,$vuType)
  {
  //var_dump($vuType); exit();
  if($vuType == 'All')
    {
    $query = $this->db->select("voucher_particular.*,vaucher.*")
                    ->from('voucher_particular')
                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                    ->where('YEAR(vaucher.vuDate)',$year)
                    ->order_by('vaucher.vuDate','asc')
                    ->get()
                    ->result();
    }
  else
    {
    //var_dump($vuType); 
    $stype = substr($vuType,0,1);
    $catid = substr($vuType,1);
    //var_dump($stype); var_dump($catid); exit();
    $query = $this->db->select("voucher_particular.*,vaucher.*")
                    ->from('voucher_particular')
                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                    ->where('YEAR(vaucher.vuDate)',$year)
                    ->where('voucher_particular.catype',$stype)
                    ->where('voucher_particular.caid',$catid)
                    ->order_by('vaucher.vuDate','asc')
                    ->get()
                    ->result();
    }
    // var_dump(count($query)); exit();
  return $query;  
}

public function get_dvoucher_2ledger_data($sdate,$edate,$vuType)
  {
  if($vuType == 'All')
    {
    $emp = $this->db->select("voucher_particular.caid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('DATE(vaucher.vuDate) >=', $sdate)
                ->where('DATE(vaucher.vuDate) <=', $edate)
                ->where('voucher_particular.catype','L')
                ->get()
                ->result_array();
    
    $custid = array_map (function($value){
      return $value['caid'];
      },$emp);

    if($custid)
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',$custid)
              ->where('status','Active')
              ->get()
              ->result();
      }
    else
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',0)
              ->where('status','Active')
              ->get()
              ->result();
      }
    }
  else
    {
    $emp = $this->db->select("voucher_particular.caid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('DATE(vaucher.vuDate) >=', $sdate)
                ->where('DATE(vaucher.vuDate) <=', $edate)
                ->where('voucher_particular.catype','L')
                ->where('voucher_particular.caid', $vuType)
                ->get()
                ->result_array();
    
    $custid = array_map (function($value){
      return $value['caid'];
      },$emp);

    if($custid)
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',$custid)
              ->where('status','Active')
              ->get()
              ->result();
      }
    else
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',0)
              ->where('status','Active')
              ->get()
              ->result();
      }
    }
  return $query;  
}

public function get_mvoucher_2ledger_data($month,$year,$vuType)
  {
  if($vuType == 'All')
    {
    $emp = $this->db->select("voucher_particular.caid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->get()
                ->result_array();
    
    $custid = array_map (function($value){
      return $value['caid'];
      },$emp);

    if($custid)
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',$custid)
              ->where('status','Active')
              ->get()
              ->result();
      }
    else
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',0)
              ->where('status','Active')
              ->get()
              ->result();
      }
    }
  else
    {
    // var_dump($stype);exit();
    $emp = $this->db->select("voucher_particular.caid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->where('voucher_particular.caid', $vuType)
                ->get()
                ->result_array();
    
    $custid = array_map (function($value){
      return $value['caid'];
      },$emp);

    if($custid)
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',$custid)
              ->where('status','Active')
              ->get()
              ->result();
      }
    else
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',0)
              ->where('status','Active')
              ->get()
              ->result();
      }
    }
  return $query;  
}

public function get_yvoucher_2ledger_data($year,$vuType)
  {
  if($vuType == 'All')
    {
    $emp = $this->db->select("voucher_particular.caid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->get()
                ->result_array();
    
    $custid = array_map (function($value){
      return $value['caid'];
      },$emp);

    if($custid)
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',$custid)
              ->where('status','Active')
              ->get()
              ->result();
      }
    else
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',0)
              ->where('status','Active')
              ->get()
              ->result();
      }
    }
  else
    {
    //var_dump($query);//exit();
    $emp = $this->db->select("voucher_particular.caid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->where('voucher_particular.caid', $vuType)
                ->get()
                ->result_array();
    
    $custid = array_map (function($value){
      return $value['caid'];
      },$emp);
    //var_dump($custid);exit();
    if($custid)
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',$custid)
              ->where('status','Active')
              ->get()
              ->result();
      }
    else
      {
      $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('caid',0)
              ->where('status','Active')
              ->get()
              ->result();
      }
    }
  return $query;  
}

public function get_income_is_data()
  {
  $said = ['6','7','8','9','10'];
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('voucher_particular.catype','G')
                ->where_in('matid',$said)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.chBalance")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('voucher_particular.catype','L')
                //->where('catid',4)
                ->where_in('matid',$said)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.catid")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->where('voucher_particular.catype','M')
                ->where_in('caid',$said)
                ->get()
                ->row();
    // var_dump($query);exit();
  if($query)
    {
    $amount1 = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount1 = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  if($query3)
    {
    $amount3 = ($query3->ctotal-$query3->dtotal);
    }
  else
    {
    $amount3 = 0;
    }
  $tamount = $amount1+$amount2+$amount3;
  
  return $tamount;  
}

public function get_cost_is_data()
  {
  $purchase = $this->db->select("SUM(tAmount) as total")
                ->from('purchase')
                ->get()
                ->row();
  $preturns = $this->db->select("SUM(tAmount) as total")
                ->from('preturns')
                ->get()
                ->row();
                
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('matid',12)
                ->get()
                ->row();

  $amount = ($query->ctotal+$purchase->total)-($preturns->total-$query->dtotal);
  
  return $amount;  
}

public function get_cogs_is_data()
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    // var_dump($oinv); exit();
      
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->where('caid',5)
                ->where('catype','M')
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->ctotal-$purchase->dtotal;
    }
  else
    {
    $pua = 0;
    }
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;

  
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    // var_dump($tsales); exit();
  
  $sales = $this->db->select("sale_product.quantity,sale_product.pid, products.pprice as tpprice, products.pid")
                  ->FROM('sale_product')
                  ->join('products', 'products.pid = sale_product.pid', 'left')
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    
  $sale = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->where('caid',4)
                ->where('catype','M')
                ->get()
                ->row();
  if($sale)
    {
    $tsa = ($sale->ctotal-$sale->dtotal);
    }
  else
    {
    $tsa = 0;
    }
  $tamount = (($oinv+$pua+$tdexp)-($tsales));
  return $tamount;  
}

public function get_ocogs_is_data()
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }

  return $oinv;  
}

public function get_pcogs_is_data()
  {
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->where('caid',19)
                ->where('catype','M')
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
    
  return $pua;  
}

public function get_scogs_is_data()
  {
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    // var_dump($tsales);exit();
 
  $cinv = $tsales - $tsreturns;
  
  return $cinv;  
}

public function get_ecogs_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  return $tdexp;  
}

public function get_dexpense_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('matid',12)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('matid',12)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->where('matid',12)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->dtotal-$query->ctotal) + ($query1->dtotal-$query1->ctotal)+ ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_oincome_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','L')
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','G')
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_deftax_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->where('caid',71)
                ->where('voucher_particular.catype','L')
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('satid',71)
                ->where('voucher_particular.catype','G')
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_aexpense_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('satid',28)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_sexpense_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('satid',29)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_fexpense_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('voucher_particular.caid',14)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->dtotal-$query->ctotal);
    }
  else
    {
    $amount = 0;
    }
  $tamount = $amount;
  
  return $tamount;  
}

public function get_incgain_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('voucher_particular.caid',15)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_expgain_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('voucher_particular.caid',16)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_inctax_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('voucher_particular.caid',17)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrgain_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('child_atype.caid',21)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrexp_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->where('child_atype.caid',22)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_surplus_is_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->where('sub_atype.satid',70)
                ->where('voucher_particular.catype','G')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_closing_inventory_data()
  {
  $query = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->get()
                  ->result();
                  // var_dump($query); exit();
  return $query;  
}

public function get_revenue_data()
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                      ->from('voucher_particular')
                      ->join('child_atype', 'child_atype.caid = voucher_particular.caid', 'left')
                      ->where('matid', 8)
                      ->where('voucher_particular.catype', 'L')
                      ->get()
                      ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'G')
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'M')
                  ->get()
                  ->row();
  if($query)
    {
    $amount = ($query->ctotal - $query->dtotal) + ($query1->ctotal - $query1->dtotal) + ($query3->ctotal - $query3->dtotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;
}

public function get_revenue_daily_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                      ->from('voucher_particular')
                      ->join('child_atype', 'child_atype.caid = voucher_particular.caid', 'left')
                      ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                      ->where('matid', 8)
                      ->where('voucher_particular.catype', 'L')
                      ->where('DATE(vaucher.vuDate) >=',$sdate)
                      ->where('DATE(vaucher.vuDate) <=',$edate)
                      ->get()
                      ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'G')
                  ->where('DATE(vaucher.vuDate) >=',$sdate)
                  ->where('DATE(vaucher.vuDate) <=',$edate)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'M')
                  ->where('DATE(vaucher.vuDate) >=',$sdate)
                  ->where('DATE(vaucher.vuDate) <=',$edate)
                  ->get()
                  ->row();
  if($query)
    {
    $amount = ($query->ctotal - $query->dtotal) + ($query1->ctotal - $query1->dtotal) + ($query3->ctotal - $query3->dtotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;
}

public function get_income_dis_data($sdate,$edate)
  {
  $said = ['6','7','8','9','10'];
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','G')
                ->where_in('matid',$said)
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.chBalance,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','L')
                ->where_in('matid',$said)
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','M')
                ->where_in('caid',$said)
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
    // var_dump($query);exit();
  if($query)
    {
    $amount1 = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount1 = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  if($query3)
    {
    $amount3 = ($query3->ctotal-$query3->dtotal);
    }
  else
    {
    $amount3 = 0;
    }
  $tamount = $amount1+$amount2+$amount3;
  
  return $tamount;  
}

public function get_cogs_dis_data_old($sdate,$edate)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('DATE(stock.regdate) >=',$sdate)
                  ->where('DATE(stock.regdate) <=',$edate)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    // var_dump($oinv); exit();
      
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('DATE(returns_product.regdate) >=',$sdate)
                  ->where('DATE(returns_product.regdate) <=',$edate)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    // var_dump($tsreturns); exit();

  
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('DATE(vaucher.vuDate) >=',$sdate)
                  ->where('DATE(vaucher.vuDate) <=',$edate)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    // var_dump($tsales); exit();
    
    // echo($oinv.'<br>'.$pua.'<br>'.$tdexp.'<br>'.$tsales);exit();
  
    
  $sale = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',4)
                ->where('catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($sale)
    {
    $tsa = ($sale->ctotal-$sale->dtotal);
    }
  else
    {
    $tsa = 0;
    }
  $cinv = $tsreturns - $tsales;
  $tamount = (($oinv+$pua+$tdexp)-$cinv);
  return $tamount;
}

public function get_cogs_dis_data($sdate,$edate)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('DATE(stock.regdate) <',$sdate)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    // var_dump($oinv); exit();
      
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;

  
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('DATE(sale_product.regdate) >=',$sdate)
                  ->where('DATE(sale_product.regdate) <=',$edate)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    // var_dump($tsales); exit();
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('DATE(returns_product.regdate) >=',$sdate)
                  ->where('DATE(returns_product.regdate) <=',$edate)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    // var_dump($tsreturns); exit();
    
    // echo($oinv.'<br>'.$pua.'<br>'.$tdexp.'<br>'.$tsales);exit();
  
    
  $sale = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',4)
                ->where('catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($sale)
    {
    $tsa = ($sale->ctotal-$sale->dtotal);
    }
  else
    {
    $tsa = 0;
    }
  $cinv = $tsreturns - $tsales;
  $tamount = (($oinv+$pua+$tdexp)-$cinv);
    
  return $tamount;  
}

public function get_ocogs_dis_data($sdate,$edate)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('DATE(stock.regdate) <',$sdate)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
  
  return $oinv;  
}

public function get_pcogs_dis_data($sdate,$edate)
  {
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
  
  return $pua;  
}

public function get_scogs_dis_data($sdate,$edate)
  {
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('DATE(sale_product.regdate) >=',$sdate)
                  ->where('DATE(sale_product.regdate) <=',$edate)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    // var_dump($tsales); exit();
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('DATE(returns_product.regdate) >=',$sdate)
                  ->where('DATE(returns_product.regdate) <=',$edate)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    
  $cinv = $tsales - $tsreturns;
    
  return $cinv;  
}

public function get_ecogs_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;

  return $tdexp;  
}

public function get_oincome_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','L')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','G')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_deftax_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',71)
                ->where('voucher_particular.catype','L')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',71)
                ->where('voucher_particular.catype','G')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_aexpense_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype', 'L')
                ->where('matid',9)
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 9)
                  ->where('voucher_particular.catype', 'G')
                  ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 9)
                  ->where('voucher_particular.catype', 'M')
                  ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                  ->get()
                  ->row();
  
  if($query)
    {
    $amount = ($query->dtotal - $query->ctotal) + ($query1->dtotal - $query1->ctotal) + ($query3->dtotal - $query3->ctotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_sexpense_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',29)
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_fexpense_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',14)
                ->where('voucher_particular.catype','L')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->dtotal-$query->ctotal);
    }
  else
    {
    $amount = 0;
    }
  $tamount = $amount;
  
  return $tamount;  
}

public function get_incgain_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',15)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_expgain_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',16)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_inctax_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',17)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrgain_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',21)
                ->where('voucher_particular.catype','M')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrexp_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',21)
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->where('voucher_particular.catype','M')
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_surplus_dis_data($sdate,$edate)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('sub_atype.satid',70)
                ->where('voucher_particular.catype','G')
                ->where('DATE(vaucher.vuDate) >=',$sdate)
                ->where('DATE(vaucher.vuDate) <=',$edate)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_income_mis_data($month,$year)
  {
  $said = ['6','7','8','9','10'];
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','G')
                ->where_in('matid',$said)
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.chBalance,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','L')
                ->where_in('matid',$said)
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','M')
                ->where_in('caid',$said)
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
    // var_dump($query);exit();
  if($query)
    {
    $amount1 = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount1 = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  if($query3)
    {
    $amount3 = ($query3->ctotal-$query3->dtotal);
    }
  else
    {
    $amount3 = 0;
    }
  $tamount = $amount1+$amount2+$amount3;
  
  return $tamount;  
}

public function get_oincome_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','L')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','G')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_deftax_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',71)
                ->where('voucher_particular.catype','L')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',71)
                ->where('voucher_particular.catype','G')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_aexpense_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype', 'L')
                ->where('matid',9)
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 9)
                  ->where('voucher_particular.catype', 'G')
                  ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 9)
                  ->where('voucher_particular.catype', 'M')
                  ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  
  if($query)
    {
    $amount = ($query->dtotal - $query->ctotal) + ($query1->dtotal - $query1->ctotal) + ($query3->dtotal - $query3->ctotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_sexpense_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',29)
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_fexpense_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',14)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->dtotal-$query->ctotal);
    }
  else
    {
    $amount = 0;
    }
  $tamount = $amount;
  
  return $tamount;  
}

public function get_incgain_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',15)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_expgain_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',16)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_inctax_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',17)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrgain_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',21)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrexp_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('child_atype.matid',21)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_surplus_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('sub_atype.satid',70)
                ->where('voucher_particular.catype','G')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_cogs_mis_data($month,$year)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('MONTH(stock.regdate)',$month)
                  ->where('YEAR(stock.regdate) <',$year)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    // var_dump($oinv); exit();
      
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('MONTH(returns_product.regdate)',$month)
                  ->where('YEAR(returns_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    // var_dump($tsreturns); exit();

  
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('MONTH(sale_product.regdate)',$month)
                  ->where('YEAR(sale_product.regdate)',$year)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    
  $sale = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',4)
                ->where('catype','M')
                ->where('MONTH(vaucher.vuDate)',$month)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($sale)
    {
    $tsa = ($sale->ctotal-$sale->dtotal);
    }
  else
    {
    $tsa = 0;
    }
  $cinv = $tsreturns - $tsales;
  $tamount = (($oinv+$pua+$tdexp)-$cinv);
  return $tamount;
}

public function get_ocogs_mis_data($month,$year)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('MONTH(stock.regdate) <',$month)
                  ->where('YEAR(stock.regdate) <',$year)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }

  return $oinv;  
}

public function get_pcogs_mis_data($month,$year)
  {
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('MONTH(vaucher.vuDate) >=',$month)
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }

  return $pua;  
}

public function get_scogs_mis_data($month,$year)
  {
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('MONTH(returns_product.regdate) >=',$month)
                  ->where('YEAR(returns_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('MONTH(sale_product.regdate) >=',$month)
                  ->where('YEAR(sale_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }

  $cinv = $tsales - $tsreturns;
  
  return $cinv;  
}

public function get_ecogs_mis_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('MONTH(vaucher.vuDate) >=',$month)
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('MONTH(vaucher.vuDate) >=',$month)
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('MONTH(vaucher.vuDate) >=',$month)
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  return $tdexp;  
}

public function get_revenue_monthly_data($month,$year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                      ->from('voucher_particular')
                      ->join('child_atype', 'child_atype.caid = voucher_particular.caid', 'left')
                      ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                      ->where('matid', 8)
                      ->where('voucher_particular.catype', 'L')
                      ->where('MONTH(vaucher.vuDate)',$month)
                      ->where('YEAR(vaucher.vuDate)',$year)
                      ->get()
                      ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'G')
                  ->where('MONTH(vaucher.vuDate)',$month)
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'M')
                  ->where('MONTH(vaucher.vuDate)',$month)
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  if($query)
    {
    $amount = ($query->ctotal - $query->dtotal) + ($query1->ctotal - $query1->dtotal) + ($query3->ctotal - $query3->dtotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;
}

public function get_revenue_yearly_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                      ->from('voucher_particular')
                      ->join('child_atype', 'child_atype.caid = voucher_particular.caid', 'left')
                      ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                      ->where('matid', 8)
                      ->where('voucher_particular.catype', 'L')
                      ->where('YEAR(vaucher.vuDate)',$year)
                      ->get()
                      ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'G')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'M')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  if($query)
    {
    $amount = ($query->ctotal - $query->dtotal) + ($query1->ctotal - $query1->dtotal) + ($query3->ctotal - $query3->dtotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;
}

public function get_cogs_yis_data($year)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('YEAR(stock.regdate) <',$year)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    // var_dump($oinv); exit();
      
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('YEAR(returns_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    // var_dump($tsreturns); exit();

  
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('YEAR(sale_product.regdate)',$year)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    
  $sale = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',4)
                ->where('catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($sale)
    {
    $tsa = ($sale->ctotal-$sale->dtotal);
    }
  else
    {
    $tsa = 0;
    }
  $cinv = $tsreturns - $tsales;
  $tamount = (($oinv+$pua+$tdexp)-$cinv);
  return $tamount;  
}

public function get_ocogs_yis_data($year)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('YEAR(stock.regdate) <',$year)
                  ->get()
                  ->result();
  $oinv = 0;
  
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }

  return $oinv;  
}

public function get_pcogs_yis_data($year)
  {
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
    
  return $pua;  
}

public function get_scogs_yis_data($year)
  {
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('YEAR(returns_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
    
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('YEAR(sale_product.regdate)',$year)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    // var_dump($tsales);exit();
 
  $cinv = $tsales - $tsreturns;
  
  return $cinv;  
}

public function get_ecogs_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  return $tdexp;  
}

public function get_income_yis_data($year)
  {
  $said = ['6','7','8','9','10'];
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','G')
                ->where_in('matid',$said)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.chBalance,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','L')
                ->where_in('matid',$said)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype','M')
                ->where_in('caid',$said)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
    // var_dump($query);exit();
  if($query)
    {
    $amount1 = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount1 = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  if($query3)
    {
    $amount3 = ($query3->ctotal-$query3->dtotal);
    }
  else
    {
    $amount3 = 0;
    }
  $tamount = $amount1+$amount2+$amount3;
  
  return $tamount;  
}

public function get_oincome_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','L')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_deftax_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',71)
                ->where('voucher_particular.catype','L')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',71)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_aexpense_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype', 'L')
                ->where('matid',9)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 9)
                  ->where('voucher_particular.catype', 'G')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 9)
                  ->where('voucher_particular.catype', 'M')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  
  if($query)
    {
    $amount = ($query->dtotal - $query->ctotal) + ($query1->dtotal - $query1->ctotal) + ($query3->dtotal - $query3->ctotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_sexpense_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype', 'L')
                ->where('matid',10)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 10)
                  ->where('voucher_particular.catype', 'G')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid',10)
                  ->where('voucher_particular.catype', 'M')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  
  if($query)
    {
    $amount = ($query->dtotal - $query->ctotal) + ($query1->dtotal - $query1->ctotal) + ($query3->dtotal - $query3->ctotal);
    }
//   if($query)
//     {
//     $amount = $query->dtotal-$query->ctotal;
//     }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_fexpense_yis_data($year)
  {
//   $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
//                 ->from('voucher_particular')
//                 ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
//                 ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
//                 ->where('voucher_particular.caid',14)
//                 ->where('voucher_particular.catype','M')
//                 ->where('YEAR(vaucher.vuDate)',$year)
//                 ->get()
//                 ->row();
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.catype', 'L')
                ->where('matid',11)
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 11)
                  ->where('voucher_particular.catype', 'G')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 11)
                  ->where('voucher_particular.catype', 'M')
                  ->where('YEAR(vaucher.vuDate)',$year)
                  ->get()
                  ->row();
  
  if($query)
    {
    $amount = ($query->dtotal - $query->ctotal) + ($query1->dtotal - $query1->ctotal) + ($query3->dtotal - $query3->ctotal);
    }
  else
    {
    $amount = 0;
    }

  $tamount = $amount;
  
  return $tamount;  
}

public function get_incgain_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',15)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_expgain_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',16)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_inctax_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',17)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrgain_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',21)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrexp_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',21)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_surplus_yis_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('sub_atype.satid',70)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_revenue_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                      ->from('voucher_particular')
                      ->join('child_atype', 'child_atype.caid = voucher_particular.caid', 'left')
                      ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                      ->where('matid', 8)
                      ->where('voucher_particular.catype', 'L')
                      ->where('YEAR(vaucher.vuDate) <=',$year)
                      ->get()
                      ->row();
                      
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                  ->from('voucher_particular')
                  ->join('sub_atype', 'sub_atype.satid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'G')
                  ->where('YEAR(vaucher.vuDate) <=',$year)
                  ->get()
                  ->row();
                  
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                  ->from('voucher_particular')
                  ->join('major_atype', 'major_atype.matid = voucher_particular.caid', 'left')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('matid', 8)
                  ->where('voucher_particular.catype', 'M')
                  ->where('YEAR(vaucher.vuDate) <=',$year)
                  ->get()
                  ->row();
  if($query)
    {
    $amount = ($query->ctotal - $query->dtotal) + ($query1->ctotal - $query1->dtotal) + ($query3->ctotal - $query3->dtotal);
    }
  else
    {
    $amount = 0;
    }
  return $amount;
}

public function get_cogs_equety_statement_data($year)
  {
  $stock = $this->db->select("stock.tquantity,products.pprice as tpprice,stock.pid")
                  ->FROM('stock')
                  ->join('products','products.pid = stock.pid','left')
                  ->where('YEAR(stock.regdate) <',$year)
                  ->get()
                  ->result();
  $oinv = 0;
  foreach($stock as $value)
    {
    $oinv += $value->tpprice*$value->tquantity;
    }
    // var_dump($oinv); exit();
      
  $purchase = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',5)
                ->where('catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($purchase)
    {
    $pua = $purchase->dtotal-$purchase->ctotal;
    }
  else
    {
    $pua = 0;
    }
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','L')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  $query3 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,major_atype.matid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',12)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $ldexpa = $query->dtotal-$query->ctotal;
    }
  else
    {
    $ldexpa = 0;
    }
  if($query1)
    {
    $gdexpa = ($query1->dtotal-$query1->ctotal);
    }
  else
    {
    $gdexpa = 0;
    }
  if($query3)
    {
    $mdexpa = ($query3->dtotal-$query3->ctotal);
    }
  else
    {
    $mdexpa = 0;
    }
  $tdexp = $ldexpa+$gdexpa+$mdexpa;
  
  $sreturns = $this->db->select("returns_product.quantity,products.pprice as tpprice,returns_product.pid")
                  ->FROM('returns_product')
                  ->join('products','products.pid = returns_product.pid','left')
                  ->where('YEAR(returns_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsreturns = 0;
  
  foreach($sreturns as $value)
    {
    $tsreturns += $value->tpprice*$value->quantity;
    }
  
  $sales = $this->db->select("sale_product.quantity,products.pprice as tpprice,sale_product.pid")
                  ->FROM('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->where('YEAR(sale_product.regdate) <=',$year)
                  ->get()
                  ->result();
  $tsales = 0;
  
  foreach($sales as $value)
    {
    $tsales += $value->tpprice*$value->quantity;
    }
    
  $sale = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('caid',4)
                ->where('catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($sale)
    {
    $tsa = ($sale->ctotal-$sale->dtotal);
    }
  else
    {
    $tsa = 0;
    }
  $cinv = $tsreturns - $tsales;
  $tamount = (($oinv+$pua+$tdexp)-$cinv);
  return $tamount;  
}

public function get_oincome_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','L')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  $query1 = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('matid',11)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->ctotal-$query->dtotal);
    }
  else
    {
    $amount = 0;
    }
  if($query1)
    {
    $amount2 = ($query1->ctotal-$query1->dtotal);
    }
  else
    {
    $amount2 = 0;
    }
  $tamount = $amount+$amount2;
  return $tamount;  
}

public function get_aexpense_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',28)
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_sexpense_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('satid',29)
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_fexpense_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',14)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = ($query->dtotal-$query->ctotal);
    }
  else
    {
    $amount = 0;
    }
  
  return $amount;  
}

public function get_incgain_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',15)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_expgain_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',16)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_inctax_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('voucher_particular.caid',17)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_surplus_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('child_atype.caid',22)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_deftax_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('child_atype.caid',22)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrgain_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('sub_atype.satid',70)
                ->where('voucher_particular.catype','G')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->ctotal-$query->dtotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
}

public function get_unrexp_equety_statement_data($year)
  {
  $query = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.catid,vaucher.vuDate")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->where('child_atype.caid',22)
                ->where('voucher_particular.catype','M')
                ->where('YEAR(vaucher.vuDate) <=',$year)
                ->get()
                ->row();
  if($query)
    {
    $amount = $query->dtotal-$query->ctotal;
    }
  else
    {
    $amount = 0;
    }
  return $amount;  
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
  if($_SESSION['role'] > 2)
    {
    $query = $this->db->select('
                        stock.*,
                        products.pName,
                        products.pCode,
                        products.pprice,
                        products.sprice,
                        products.rprice,
                        products.catid,
                        products.ptid,
                        products.untid,
                        products.showStock,
                        company.compid')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->join('company','company.compid = stock.compid','left')
                ->where_in('stock.pid',$empid)
                ->where('tquantity > 0')
                ->where('stock.compid',$_SESSION['compid'])
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('
                        stock.*,
                        products.pName,
                        products.pCode,
                        products.pprice,
                        products.sprice,
                        products.rprice,
                        products.catid,
                        products.ptid,
                        products.untid,
                        products.showStock,
                        company.compid')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->join('company','company.compid = stock.compid','left')
                ->where_in('stock.pid',$empid)
                ->where('stock.tquantity > 0')
                ->get()
                ->result();
    }
  return $query;  
}

public function get_product_sstock_data($catid,$scatid)
  {
  if($_SESSION['role'] > 2)
    {
    if($scatid == 'All')
      {
      $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('catid',$catid)
                ->where('tquantity > 0')
                ->where('stock.compid',$_SESSION['compid'])
                ->get()
                ->result();
      }
    else
      {
      $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('catid',$catid)
                ->where('scatid',$scatid)
                ->where('tquantity > 0')
                ->where('stock.compid',$_SESSION['compid'])
                ->get()
                ->result();
      }
    }
  else
    {
    if($scatid == 'All')
      {
      $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('catid',$catid)
                ->where('tquantity > 0')
                ->get()
                ->result();
      }
    else
      {
      $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('catid',$catid)
                ->where('scatid',$scatid)
                ->where('tquantity > 0')
                ->get()
                ->result();
      }
    }
  return $query;  
}

public function get_product_ptype_sstock_data($catid)
  {
  if($_SESSION['role'] > 2)
    {
    $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('tquantity > 0')
                ->where('ptid', $catid)
                ->where('stock.compid',$_SESSION['compid'])
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('stock.*,products.*')
                ->from('stock')
                ->join('products','products.pid = stock.pid','left')
                ->where('tquantity > 0')
                ->where('ptid', $catid)
                ->get()
                ->result();
    }
  return $query;  
}

public function get_damage_product_stock_data()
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
                        ds_product.*,
                        products.pName,
                        products.pCode,
                        products.pprice,
                        products.sprice,
                        products.catid,
                        products.untid')
                ->from('ds_product')
                ->join('products','products.pid = ds_product.pid','left')
                ->where_in('ds_product.pid',$empid)
                ->where('quantity > 0')
                ->get()
                ->result();
  return $query;  
}

public function get_damage_product_sstock_data($catid)
  {
  $query = $this->db->select('ds_product.*,products.*')
                ->from('ds_product')
                ->join('products','products.pid = ds_product.pid','left')
                ->where('catid',$catid)
                ->where('quantity > 0')
                ->get()
                ->result();
  return $query;  
}

public function get_damage_product_ptype_sstock_data($catid)
  {
    $query = $this->db->select('ds_product.*,products.*')
                ->from('ds_product')
                ->join('products','products.pid = ds_product.pid','left')
                ->where('quantity > 0')
                ->where('ptid', $catid)
                ->get()
                ->result();
  return $query;  
}

public function get_payable_account_data()
  {
  $query = $this->db->select("*")
                  ->from('sub_atype')
                  ->where_in('satid',9)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_payable_caccount_data()
  {
  $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where_in('satid',9)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_expense_account_data()
  {
  $query = $this->db->select("*")
                  ->from('major_atype')
                  ->where('matid',12)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_expense_saccount_data()
  {
  $query = $this->db->select("*")
                  ->from('sub_atype')
                  ->where('matid',12)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_expense_caccount_data()
  {
  $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where('matid',12)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_purchase_type_data()
  {
  $cat = ['1','2','3','4'];
  $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where('satid',6)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}
public function get_paymode_data()
  {
  $cat = ['3','37','38'];
  $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where_in('satid',$cat)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_purchses_data()
  {
  $query = $this->db->select('
                        purchase.*,
                        company.compName')
                ->from('purchase')
                ->join('company','company.compid = purchase.compid','left')
                ->get()
                ->result();
  return $query;
}

public function get_dpurchses_data($sdate,$edate)
  {
  $query = $this->db->select('
                        purchase.*,
                        company.compName')
                ->from('purchase')
                ->join('company','company.compid = purchase.compid','left')
                ->where('purchase.puDate >=',$sdate)
                ->where('purchase.puDate <=',$edate)
                ->get()
                ->result();
  return $query;  
}

public function get_mpurchses_data($month,$year)
  {
  $query = $this->db->select('
                        purchase.*,
                        company.compName')
                ->from('purchase')
                ->join('company','company.compid = purchase.compid','left')
                ->where('MONTH(puDate)',$month)
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_ypurchses_data($year)
  {
  $query = $this->db->select('
                        purchase.*,
                        company.compName')
                ->from('purchase')
                ->join('company','company.compid = purchase.compid','left')
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
  return $query;  
}

public function get_receiveable_account_data()
  {
  $query = $this->db->select("*")
                  ->from('sub_atype')
                  ->where_in('matid',4)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_receiveable_caccount_data()
  {
  $status = ['5','56', '40', '41', '42', '43', '44','45','46','47','48','49'];
  if($_SESSION['all_sale'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where_in('satid',$status)
                  ->where('status','Active')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where_in('satid',$status)
                  ->where('compid',$_SESSION['compid'])
                  ->where('regby',$_SESSION['uid'])
                  ->where('status','Active')
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_income_account_data()
  {
  $query = $this->db->select("*")
                  ->from('major_atype')
                  ->where('matid',8)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_income_saccount_data()
  {
  $query = $this->db->select("*")
                  ->from('sub_atype')
                  ->where('matid',8)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}

public function get_income_caccount_data()
  {
  $query = $this->db->select("*")
                  ->from('child_atype')
                  ->where('matid',8)
                  ->where('status','Active')
                  ->get()
                  ->result();
  return $query;  
}


public function get_salesdata($id)
  {
  $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                  ->from('sales')
                  ->join('child_atype','child_atype.caid = sales.custid','left')
                  ->where('sales.sstatus',1)
                  ->get()
                  ->row();
  return $query;  
}
public function get_sales_products_data($id)
  {
  $query = $this->db->select('
                          sale_product.*,
                          products.pName,products.pCode,products.warranty,
                          sma_units.untName')
                  ->from('sale_product')
                  ->join('products','products.pid = sale_product.pid','left')
                  ->join('sma_units','sma_units.untid = products.untid','left')
                  ->where('sale_product.said', $id)
                  ->get()
                  ->result();
  return $query;  
}

public function get_sales_data()
  {
  if($_SESSION['all_sale'] == 1)
    {
    $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                  ->from('sales')
                  ->join('child_atype','child_atype.caid = sales.custid','left')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                  ->from('sales')
                  ->join('child_atype','child_atype.caid = sales.custid','left')
                  ->where('sales.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_dsales_data($sdate,$edate,$method,$empid,$status)
  {
  if($_SESSION['all_sale'] == 1)
    {
    if($method == 'All' && $empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',$status)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',$status)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    else if($empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else if($empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    else if($empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else if($empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$empid)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',$status)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    }
  else
    {
    if($method == 'All' && $empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',$status)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',$status)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.regby',$empid)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',$status)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    }
    
  return $query;  
}

public function get_msales_data($month,$year,$method,$empid,$status)
  {
  if($_SESSION['all_sale'] == 1)
    {
    if($method == 'All' && $empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    else if($empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else if($empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    else if($empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else if($empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    }
  else
    {
    if($method == 'All' && $empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    }
  return $query;  
}

public function get_ysales_data($year,$method,$empid,$status)
  {
  if($_SESSION['all_sale'] == 1)
    {
    if($method == 'All' && $empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    else if($empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else if($empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($method == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    else if($empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else if($empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->get()
                    ->result();
      }
    else if($status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.sMethod',$method)
                    ->get()
                    ->result();
      }
    else
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$empid)
                    ->get()
                    ->result();
      }
    }
  else
    {
    if($method == 'All' && $empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'All' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'cro' && $status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($method == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($empid == 'cro')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          users.userrole')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->join('users','users.uid = sales.regby','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sMethod',$method)
                    ->where('userrole',4)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else if($status == 'All')
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.regby',$empid)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    else
      {
      $query = $this->db->select('
                          sales.*,
                          child_atype.caid,
                          child_atype.cadetails')
                    ->from('sales')
                    ->join('child_atype','child_atype.caid = sales.custid','left')
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',$status)
                    ->where('sales.sMethod',$method)
                    ->where('sales.regby',$empid)
                    ->where('sales.regby',$_SESSION['uid'])
                    ->get()
                    ->result();
      }
    }
  return $query;  
}

public function get_sales_product_data()
  {
  $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails, sales.regby,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->order_by('sale_product.said', 'DESC' ) 
                    // ->limit(10000)
                    ->get()
                    ->result();

  return $query;  
}

public function get_dsales_product_data($sdate,$edate,$pid, $user)
  {
  if($pid == 'All' && $user == 'All')
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails, sales.regby,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  elseif($pid == 'All')
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails, sales.regby,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sales.sstatus',1)
                    ->where('sales.regby',$user)
                    ->get()
                    ->result();
    }
  elseif($user == 'All')
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sale_product.pid',$pid)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('sales.saDate >=',$sdate)
                    ->where('sales.saDate <=',$edate)
                    ->where('sale_product.pid',$pid)
                    ->where('sales.regby',$user)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_msales_product_data($month,$year,$pid, $user)
  {
  if($pid == 'All')
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('MONTH(sales.saDate)',$month)
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sale_product.pid',$pid)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_ysales_product_data($year,$pid, $user)
  {
  if($pid == 'All')
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('sale_product.*,sales.status,sales.invoice,sales.saDate,products.pName,products.pCode,child_atype.cadetails,sales.courier, sales.postCode')
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said', 'left')
                    ->join('products','products.pid = sale_product.pid', 'left')
                    ->join('child_atype','child_atype.caid = sales.custid', 'left')
                    // ->where('sales.compid', $_SESSION['compid'])
                    ->where('YEAR(sales.saDate)',$year)
                    ->where('sale_product.pid',$pid)
                    ->where('sales.sstatus',1)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function today_sales_amount()
  {
  $query = $this->db->select("SUM(tAmount) as total")
                  ->FROM('sales')
                  ->where('sstatus',1)
                  ->get()
                  ->row();
  return $query;  
}

public function today_purchases_amount()
  {
  $query = $this->db->select("SUM(tAmount) as total")
                  ->FROM('purchase')
                  ->get()
                  ->row();
  return $query;  
}

public function today_cvoucher_amount()
  {
  $query = $this->db->select("SUM(tcAmount) as ctotal,SUM(tdAmount) as dtotal")
                  ->FROM('vaucher')
                  ->get()
                  ->row();
  return $query;  
}
public function total_sales_amount()
  {
  $query = $this->db->select("SUM(pAmount) as total, SUM(tAmount) as ttotal")
                  ->FROM('sales')
                  ->where('compid',$_SESSION['compid'])
                  ->get()
                  ->row();
  return $query;  
}

public function total_purchases_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total,SUM(`tAmount`) as ttotal")
                  ->FROM('purchase')
                  ->where('compid',$_SESSION['compid'])
                  ->get()
                  ->row();
  return $query;  
}
public function total_sreturns_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('returns')
                  ->where('compid',$_SESSION['compid'])
                  ->get()
                  ->row();
  return $query;  
}
public function total_preturns_amount()
  {
  $query = $this->db->select("SUM(`pAmount`) as total")
                  ->FROM('preturns')
                  ->where('compid',$_SESSION['compid'])
                  ->get()
                  ->row();
  return $query;  
}
// public function total_service_amount()
//   {
//   $query = $this->db->select("
//                         SUM(tAmount) as total,
//                         SUM(cAmount) as ctotal")
//                   ->FROM('service_sale')
//                   ->get()
//                   ->row();
//   return $query;  
// }

public function total_stock()
  {
  $query = $this->db->select('SUM(tquantity) as total')
                ->from('stock')
                ->get()
                ->row();
  return $query;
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

public function get_closing_products_data()
  {
  $query = $this->db->select("
                        purchase_product.*,
                        products.pName,
                        products.pCode")
                    ->from('purchase_product')
                    ->join('products','products.pid = purchase_product.pid','left')
                    ->group_by('purchase_product.pupid')
                    ->get()
                    ->result();
  return $query;
}

public function get_dclosing_products_data($sdate,$edate)
  {
  $query = $this->db->select("
                        purchase_product.*,
                        products.pName,
                        products.pCode,
                        purchase.puDate")
                    ->from('purchase_product')
                    ->join('products','products.pid = purchase_product.pid','left')
                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                    ->group_by('purchase_product.pupid')
                    ->where('purchase.puDate >=',$sdate)
                    ->where('purchase.puDate <=',$edate)
                    ->get()
                    ->result();
  return $query;
}

public function get_mclosing_products_data($month,$year)
  {
  $query = $this->db->select("
                        purchase_product.*,
                        products.pName,
                        products.pCode,
                        purchase.puDate")
                    ->from('purchase_product')
                    ->join('products','products.pid = purchase_product.pid','left')
                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                    ->group_by('purchase_product.pupid')
                    ->where('MONTH(puDate)',$month)
                    ->where('YEAR(puDate)',$year)
                    ->get()
                    ->result();
  return $query;
}

public function get_yclosing_products_data($year)
  {
  $query = $this->db->select("
                        purchase_product.*,
                        products.pName,
                        products.pCode,
                        purchase.puDate")
                    ->from('purchase_product')
                    ->join('products','products.pid = purchase_product.pid','left')
                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                    ->group_by('purchase_product.pupid')
                    ->where('YEAR(puDate)',$year)
                    ->get()
                    ->result();
  return $query;
}

public function get_chart_ledger_account_data()
  {
  $query = $this->db->select("*")
                    ->from('child_atype')
                    ->where('catid',1)
                    ->where('status','Active')
                    ->get()
                    ->result();
  return $query;
}

public function get_ychart_ledger_data($year,$caid)
  {
  if($caid == 'All')
    {
    $query = $this->db->select("voucher_particular.*,child_atype.cadetails,vaucher.vuDate,child_aledger.depMethod")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->join('child_aledger','child_aledger.caid = child_atype.caid','left')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->where('child_aledger.depMethod','Straight Depreciation')
                ->group_by('voucher_particular.vpid')
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select("voucher_particular.*,child_atype.cadetails,vaucher.vuDate,child_aledger.depMethod")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->join('child_aledger','child_aledger.caid = child_atype.caid','left')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->where('voucher_particular.caid', $caid)
                ->where('child_aledger.depMethod','Straight Depreciation')
                ->group_by('voucher_particular.vpid')
                ->get()
                ->result();
    }
  return $query;  
}

public function get_yrchart_ledger_data($year,$caid)
  {
  if($caid == 'All')
    {
    $query = $this->db->select("voucher_particular.*,child_atype.cadetails,vaucher.vuDate,child_aledger.depMethod")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->join('child_aledger','child_aledger.caid = child_atype.caid','left')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->where('child_aledger.depMethod','Reducing Depreciation')
                ->group_by('voucher_particular.vpid')
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select("voucher_particular.*,child_atype.cadetails,vaucher.vuDate,child_aledger.depMethod")
                ->from('voucher_particular')
                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                ->join('child_aledger','child_aledger.caid = child_atype.caid','left')
                ->where('YEAR(vaucher.vuDate)',$year)
                ->where('voucher_particular.catype','L')
                ->where('voucher_particular.caid', $caid)
                ->where('child_aledger.depMethod','Reducing Depreciation')
                ->group_by('voucher_particular.vpid')
                ->get()
                ->result();
    }
  return $query;  
}

public function get_service_data($id)
  {
  $query = $this->db->select('*')
                ->from('service')
                ->where('sid',$id)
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

public function get_stock_data($id)
  {
  $query = $this->db->select('*')
                ->from('stock')
                ->where('pid',$id)
                ->get()
                ->row();
  return $query;
}

public function voucher_cust_ledger_data($custid)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$custid)
                  ->where('catype','L')
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_dcust_ledger_data($custid,$sdate,$edate)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$custid)
                  ->where('catype','L')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_mcust_ledger_data($custid,$month,$year)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$custid)
                  ->where('catype','L')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_ycust_ledger_data($custid,$year)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$custid)
                  ->where('catype','L')
                  ->where('YEAR(vuDate)',$year)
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
              ->where('status', 'Active')
              ->get()
              ->result();

  return $query;  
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
  $query = $this->db->select('
                        leave_apply.*,
                        leave_type.leaveType,
                        employees.empName,
                        employees.phone,
                        department.dptName,
                        designation.dsName')
                ->from('leave_apply')
                ->join('leave_type','leave_type.ltid = leave_apply.ltid','left')
                ->join('employees','employees.empid = leave_apply.empid','left')
                ->join('department','department.dptid = employees.dpt_id','left')
                ->join('designation','designation.dsId = employees.designation','left')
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
  $query = $this->db->select("SUM(`tAmount`) as total")
                  ->FROM('sales')
                  ->where('saDate',$date)
                  ->get()
                  ->row();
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

public function get_emp_attendance_data()
  {
  $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,employees.dpt_id,employees.empid,
                        employees.empName,
                        department.dptName,
                        designation.dsName,')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dpt_id','left')
                ->join('designation','designation.dsId = employees.designation','left')
                ->WHERE('oAddress','Present')
                ->order_by('autoid','DESC')
                //->group_by('adate')
                ->get()
                ->result();
  return $query;  
}
public function get_emp_attendance_data_machine()
  {
//   return $this->db->select('attendance.access_date,
//                             attendance.unit_name,
//                             unit_id,
//                             attendance.access_id,
//                             attendance.registration_id,
//                             GROUP_CONCAT(attendance.access_time) as time,
//                             employees.*')
//                     ->from('attendance')
//                     ->join('employees','employees.empid=attendance.registration_id')
//                     ->group_by('access_date')
//                     ->get()
//                     ->result(); 
  return $this->db->select('attendance.access_date,
                            attendance.unit_name,
                            unit_id,
                            attendance.access_id,
                            attendance.registration_id,
                            GROUP_CONCAT(attendance.access_time) as time,
                            employees.*')
                    ->from('attendance')
                    ->join('employees','employees.empCode=attendance.registration_id')
                    ->group_by('access_date')
                    ->get()
                    ->result(); 
}

public function get_emp_att2endance_data()
  {
  $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->order_by('autoid','DESC')
                //->group_by('adate')
                ->get()
                ->result();
  return $query;  
}

public function get_emp_dattendance_data($empid,$sdate,$edate)
  {
  if($empid == 'All')
    {
    $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->where('(emp_dev_attendance.adate) >=',$sdate)
                ->where('(emp_dev_attendance.adate) <=',$edate)
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->where('emp_dev_attendance.accid',$empid)
                ->where('(emp_dev_attendance.adate) >=',$sdate)
                ->where('(emp_dev_attendance.adate) <=',$edate)
                ->get()
                ->result();
    }
  return $query;  
}

public function get_emp_mattendance_data($empid,$year,$month)
  {
  if($empid == 'All')
    {
    $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->where('MONTH(emp_dev_attendance.adate)',$month)
                ->where('YEAR(emp_dev_attendance.adate)',$year)
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->where('emp_dev_attendance.accid',$empid)
                ->where('MONTH(emp_dev_attendance.adate)',$month)
                ->where('YEAR(emp_dev_attendance.adate)',$year)
                ->get()
                ->result();
    }
  return $query;  
}

public function get_emp_yattendance_data($empid,$year)
  {
  if($empid == 'All')
    {
    $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->where('YEAR(emp_dev_attendance.adate)',$year)
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('
                        emp_dev_attendance.*,
                        employees.empCode,
                        employees.empName,
                        department.dptName')
                ->from('emp_dev_attendance')
                ->join('employees','employees.empid = emp_dev_attendance.accid','left')
                ->join('department','department.dptid = employees.dptid','left')
                ->where('emp_dev_attendance.accid',$empid)
                ->where('YEAR(emp_dev_attendance.adate)',$year)
                ->get()
                ->result();
    }
  return $query;  
}

// public function get_emp_salary_data($id,$id2,$id3)
//   {
//   $emp = $this->db->select('empid')
//                 ->from('emp_payment')
//                 ->where('month',$id2)
//                 ->where('year',$id3)
//                 ->get()
//                 ->result_array();
//     // var_dump($emp); exit();
//   $emp_id = array_map (function($value){
//     return $value['empid'];
//     },$emp);
//         //var_dump($emp_id); exit();
//   if($emp_id)
//     {
//     $empid = $emp_id;
//     }
//   else
//     {
//     $empid = 0;
//     }
//     //var_dump($empid); exit();
//   return $this->db->select('salary')
//               ->from('employees')
//               ->where_not_in('empid',$empid)
//               ->where('empid',$id)
//               ->get()
//               ->row();
// }

public function get_emp_salary_data($month,$year,$id3)
  {
    //var_dump($month); var_dump($year); exit();
  $emp = $this->db->select('empid')
                ->from('emp_payment')
                ->where('month',$month)
                ->where('year',$year)
                ->get()
                ->result_array();
  //var_dump($emp); 
  $emp_id = array_map (function($value)
    {
    return $value['empid'];
    },$emp);

  if($emp_id)
    {
    $empid = $emp_id;
    }
  else
    {
    $empid = 0;
    }
    //var_dump($empid); exit();
  if($id3 == 0)
    {
    $query = $this->db->select('empid,empName,salary')
                ->from('employees')
                ->where_not_in('empid',$empid)
                ->where('status','Active')
                ->get()
                ->result();
    }
  else
    {
    $query = $this->db->select('empid,empName,salary')
                ->from('employees')
                ->where_not_in('empid',$empid)
                ->where('empid',$id3)
                ->where('status','Active')
                ->get()
                ->result();
    }
  return $query;
}

public function get_emp_inattendence_data($empid,$month,$year)
  {
  //var_dump($empid); var_dump($month); var_dump($year); exit();
  $query = $this->db->select('autoid')
                ->from('emp_dev_attendance')
                ->where_in('accid',$empid)
                ->where('month',$month)
                ->where('year',$year)
                ->where('late >',0)
                ->where('late <=',10)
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

public function get_emp_outattendence_data($empid,$month,$year)
  {
  $query = $this->db->select('autoid')
                ->from('emp_dev_attendance')
                ->where_in('accid',$empid)
                ->where('month',$month)
                ->where('year',$year)
                ->where('late >',60)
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

public function get_emp_payment_data()
  {
  $query = $this->db->select('
                        employees.empName,
                        employees.empCode,
                        emp_payment.*')
                    ->from('emp_payment')
                    ->join('employees','employees.empid = emp_payment.empid','left')
                    ->get()
                    ->result();

  return $query;  
}

public function get_memp_payment_data($month,$year,$empid)
  {
  if($empid == 'All')
    {
    $query = $this->db->select('
                        employees.empName,
                        employees.empCode,
                        emp_payment.*')
                    ->from('emp_payment')
                    ->join('employees','employees.empid = emp_payment.empid','left')
                    ->where('month',$month)
                    ->where('year',$year)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                        employees.empName,
                        employees.empCode,
                        emp_payment.*')
                    ->from('emp_payment')
                    ->join('employees','employees.empid = emp_payment.empid','left')
                    ->where('month',$month)
                    ->where('year',$year)
                    ->where('emp_payment.empid',$empid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_yemp_payment_data($year,$empid)
  {
  if($empid == 'All')
    {
    $query = $this->db->select('
                        employees.empName,
                        employees.empCode,
                        emp_payment.*')
                    ->from('emp_payment')
                    ->join('employees','employees.empid = emp_payment.empid','left')
                    ->where('year',$year)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                        employees.empName,
                        employees.empCode,
                        emp_payment.*')
                    ->from('emp_payment')
                    ->join('employees','employees.empid = emp_payment.empid','left')
                    ->where('year',$year)
                    ->where('emp_payment.empid',$empid)
                    ->get()
                    ->result();
    }
  return $query;  
}

public function get_top_sales_product_data()
  {
  if($_SESSION['all_purchase'] == 1)
    {
    $query = $this->db->select('ANY_VALUE(sales.compid) as compid,products.pName,products.pCode,SUM(sale_product.quantity) as total,sale_product.pid')
                    ->from('sale_product')
                    ->join('products','products.pid = sale_product.pid','left')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->group_by('sale_product.pid')
                    ->order_by('total','DESC')
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('ANY_VALUE(sales.compid) as compid,products.pName,products.pCode,SUM(sale_product.quantity) as total,sale_product.pid')
                    ->from('sale_product')
                    ->join('products','products.pid = sale_product.pid','left')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->where('sales.regby',$_SESSION['uid'])
                    ->group_by('sale_product.pid')
                    ->order_by('total','DESC')
                    ->get()
                    ->result();
    }
  return $query;  
}

/**
 * Dashboard: last N days sales & purchase totals (real data)
 * Returns: ['labels'=>[], 'sales'=>[], 'purchase'=>[]]
 */
public function dashboard_last_n_days_sales_purchase($days = 30)
  {
  $days = (int) $days;
  if ($days < 1) { $days = 1; }
  if ($days > 120) { $days = 120; }

  $end = new DateTime('today');
  $start = (clone $end)->modify('-'.($days - 1).' days');

  $labels = [];
  $salesMap = [];
  $purchaseMap = [];

  // Sales by day
  $salesQ = $this->db->select('saDate as d, SUM(tAmount) as total', false)
                    ->from('sales')
                    ->where('saDate >=', $start->format('Y-m-d'))
                    ->where('saDate <=', $end->format('Y-m-d'))
                    ->group_by('saDate')
                    ->get()
                    ->result();

  foreach ($salesQ as $row)
    {
    $salesMap[$row->d] = (float) $row->total;
    }

  // Purchase by day
  $purchaseQ = $this->db->select('puDate as d, SUM(tAmount) as total', false)
                       ->from('purchase')
                       ->where('puDate >=', $start->format('Y-m-d'))
                       ->where('puDate <=', $end->format('Y-m-d'))
                       ->group_by('puDate')
                       ->get()
                       ->result();

  foreach ($purchaseQ as $row)
    {
    $purchaseMap[$row->d] = (float) $row->total;
    }

  // Fill missing days with 0
  $sales = [];
  $purchase = [];
  $cur = clone $start;
  for ($i = 0; $i < $days; $i++)
    {
    $key = $cur->format('Y-m-d');
    $labels[] = $cur->format('d M');
    $sales[] = isset($salesMap[$key]) ? $salesMap[$key] : 0;
    $purchase[] = isset($purchaseMap[$key]) ? $purchaseMap[$key] : 0;
    $cur->modify('+1 day');
    }

  return [
    'labels' => $labels,
    'sales' => $sales,
    'purchase' => $purchase
      ];
}

/**
 * Dashboard: last N months sales & purchase totals (real data)
 * Returns: ['labels'=>[], 'sales'=>[], 'purchase'=>[]]
 */
public function dashboard_last_n_months_sales_purchase($months = 6)
  {
  $months = (int) $months;
  if ($months < 1) { $months = 1; }
  if ($months > 24) { $months = 24; }

  $end = new DateTime('first day of this month');
  $start = (clone $end)->modify('-'.($months - 1).' months');

  $salesMap = [];
  $purchaseMap = [];

  $salesQ = $this->db->select("DATE_FORMAT(saDate, '%Y-%m') as ym, SUM(tAmount) as total", false)
                    ->from('sales')
                    ->where('saDate >=', $start->format('Y-m-01'))
                    ->where('saDate <=', (clone $end)->modify('last day of this month')->format('Y-m-d'))
                    ->group_by("DATE_FORMAT(saDate, '%Y-%m')", false)
                    ->get()
                    ->result();

  foreach ($salesQ as $row)
    {
    $salesMap[$row->ym] = (float) $row->total;
    }

  $purchaseQ = $this->db->select("DATE_FORMAT(puDate, '%Y-%m') as ym, SUM(tAmount) as total", false)
                       ->from('purchase')
                       ->where('puDate >=', $start->format('Y-m-01'))
                       ->where('puDate <=', (clone $end)->modify('last day of this month')->format('Y-m-d'))
                       ->group_by("DATE_FORMAT(puDate, '%Y-%m')", false)
                       ->get()
                       ->result();

  foreach ($purchaseQ as $row)
    {
    $purchaseMap[$row->ym] = (float) $row->total;
    }

  $labels = [];
  $sales = [];
  $purchase = [];
  $cursor = clone $start;
  for ($i = 0; $i < $months; $i++)
    {
    $key = $cursor->format('Y-m');
    $labels[] = $cursor->format('M Y');
    $sales[] = isset($salesMap[$key]) ? $salesMap[$key] : 0;
    $purchase[] = isset($purchaseMap[$key]) ? $purchaseMap[$key] : 0;
    $cursor->modify('+1 month');
    }

  return [
    'labels' => $labels,
    'sales' => $sales,
    'purchase' => $purchase
      ];
}

/**
 * Dashboard: sales grouped by weekday for the last N days.
 * Returns: ['labels'=>[], 'sales'=>[]]
 */
public function dashboard_sales_weekday_breakdown($days = 30)
  {
  $days = (int) $days;
  if ($days < 1) { $days = 1; }
  if ($days > 120) { $days = 120; }

  $end = new DateTime('today');
  $start = (clone $end)->modify('-'.($days - 1).' days');

  $weekdayLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  $weekdayTotals = [0, 0, 0, 0, 0, 0, 0];

  $salesQ = $this->db->select('saDate, SUM(tAmount) as total', false)
                    ->from('sales')
                    ->where('saDate >=', $start->format('Y-m-d'))
                    ->where('saDate <=', $end->format('Y-m-d'))
                    ->group_by('saDate')
                    ->get()
                    ->result();

  foreach ($salesQ as $row)
    {
    $weekday = (int) date('w', strtotime($row->saDate));
    $weekdayTotals[$weekday] += (float) $row->total;
    }

  return [
    'labels' => $weekdayLabels,
    'sales' => $weekdayTotals
      ];
}

public function office_time_update($offdata,$result)
  {
  $query = $this->db->where_not_in('ot_id',$result)
                ->update('office_time',$offdata);

  return $query;  
}

public function get_sale_memo_data()
  {
  $emp = $this->db->select('rInvoice')
              ->from('delivery')
              ->where('reqType',1)
              ->get()
              ->result_array();
    // var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['rInvoice'];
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
    // var_dump($empid); exit();
  return $this->db->select('*')
              ->from('pquotation')
            //   ->where_not_in('pqCode',$empid)
              ->where('status','Approved')
              ->where('rType',1)
              ->get()
              ->result();
}

public function get_fsale_memo_data()
  {
  $emp = $this->db->select('rInvoice')
              ->from('delivery')
              ->where('reqType', 2)
              ->get()
              ->result_array();
    // var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['rInvoice'];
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
    // var_dump($empid); exit();
  return $this->db->select('*')
              ->from('pquotation')
            //   ->where_not_in('pqCode',$empid)
              ->where('status','Approved')
              ->where('rType', 2)
              ->get()
              ->result();
}

public function get_delivery_pro_data()
  {
  $emp = $this->db->select('rInvoice')
              ->from('delivery')
              ->get()
              ->result_array();
    // var_dump($emp); exit();
  $emp_id = array_map (function($value){
    return $value['rInvoice'];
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
    // var_dump($empid); exit();
  return $this->db->select('returns.*')
              ->from('returns')
            //   ->join('returns_product', 'returns_product.rt_id = returns.returnId', 'left')
            //   ->join('products', 'products.pid = returns_product.productID', 'left')
              ->where_not_in('invoice',$empid)
            //   ->where('products.refundable','1')
              ->get()
              ->result();
}


public function get_emp_sales_data($id)
  {
  $query = $this->db->select("*")
                ->FROM('sales')
                ->where('regby',$id)
                ->get()
                ->result();
  return $query;
}

public function get_emp_purchases_data($id)
  {
  $query = $this->db->select("*")
                ->FROM('purchase')
                ->where('regby',$id)
                ->get()
                ->result();
  return $query;
}

public function get_emp_vouchers_data($id)
  {
  $query = $this->db->select("*")
                ->FROM('vaucher')
                ->where('regby',$id)
                ->get()
                ->result();
  return $query;
}

public function get_emp_returns_data($id)
  {
  $query = $this->db->select("*")
                ->FROM('returns')
                ->where('regby',$id)
                ->get()
                ->result();
  return $query;
}

public function get_emp_preturns_data($id)
  {
  $query = $this->db->select("*")
                ->FROM('preturns')
                ->where('regby',$id)
                ->get()
                ->result();
  return $query;
}

public function get_emp_dsales_data($id,$sdate,$edate)
  {
  $query = $this->db->select("*")
                ->FROM('sales')
                ->where('regby',$id)
                ->where('saDate >=', $sdate)
                ->where('saDate <=', $edate)
                ->get()
                ->result();
  return $query;
}

public function get_emp_dpurchases_data($id,$sdate,$edate)
  {
  $query = $this->db->select("*")
                ->FROM('purchase')
                ->where('regby',$id)
                ->where('puDate >=', $sdate)
                ->where('puDate <=', $edate)
                ->get()
                ->result();
  return $query;
}

public function get_emp_dvouchers_data($id,$sdate,$edate)
  {
  $query = $this->db->select("*")
                ->FROM('vaucher')
                ->where('regby',$id)
                ->where('vuDate >=', $sdate)
                ->where('vuDate <=', $edate)
                ->get()
                ->result();
  return $query;
}

public function get_emp_dreturns_data($id,$sdate,$edate)
  {
  $query = $this->db->select("*")
                ->FROM('returns')
                ->where('regby',$id)
                ->where('srDate >=', $sdate)
                ->where('srDate <=', $edate)
                ->get()
                ->result();
  return $query;
}

public function get_emp_dpreturns_data($id,$sdate,$edate)
  {
  $query = $this->db->select("*")
                ->FROM('preturns')
                ->where('regby',$id)
                ->where('prDate >=', $sdate)
                ->where('prDate <=', $edate)
                ->get()
                ->result();
  return $query;
}

public function get_emp_msales_data($id,$month,$year)
  {
  $query = $this->db->select("*")
                ->FROM('sales')
                ->where('regby',$id)
                ->where('MONTH(saDate)',$month)
                ->where('YEAR(saDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_mpurchases_data($id,$month,$year)
  {
  $query = $this->db->select("*")
                ->FROM('purchase')
                ->where('regby',$id)
                ->where('MONTH(puDate)',$month)
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_mvouchers_data($id,$month,$year)
  {
  $query = $this->db->select("*")
                ->FROM('vaucher')
                ->where('regby',$id)
                ->where('MONTH(vuDate)',$month)
                ->where('YEAR(vuDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_mreturns_data($id,$month,$year)
  {
  $query = $this->db->select("*")
                ->FROM('returns')
                ->where('regby',$id)
                ->where('MONTH(srDate)',$month)
                ->where('YEAR(srDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_mpreturns_data($id,$month,$year)
  {
  $query = $this->db->select("*")
                ->FROM('preturns')
                ->where('regby',$id)
                ->where('MONTH(prDate)',$month)
                ->where('YEAR(prDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_ysales_data($id,$year)
  {
  $query = $this->db->select("*")
                ->FROM('sales')
                ->where('regby',$id)
                ->where('YEAR(saDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_ypurchases_data($id,$year)
  {
  $query = $this->db->select("*")
                ->FROM('purchase')
                ->where('regby',$id)
                ->where('YEAR(puDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_yvouchers_data($id,$year)
  {
  $query = $this->db->select("*")
                ->FROM('vaucher')
                ->where('regby',$id)
                ->where('YEAR(vuDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_yreturns_data($id,$year)
  {
  $query = $this->db->select("*")
                ->FROM('returns')
                ->where('regby',$id)
                ->where('YEAR(srDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function get_emp_ypreturns_data($id,$year)
  {
  $query = $this->db->select("*")
                ->FROM('preturns')
                ->where('regby',$id)
                ->where('YEAR(prDate)',$year)
                ->get()
                ->result();
  return $query;
}

public function sales_cust_ledger_data($custid)
  {
  $query = $this->db->select("*")
                  ->from('sales')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_cust33_ledger_data($custid)
  {
  $query = $this->db->select("voucher_particular.*,vaucher.vuDate,vaucher.vuCode")
                  ->from('voucher_particular')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('caid',$id)
                  ->where('catype','L')
                  ->get()
                  ->result();
  return $query;  
}

public function return_cust_ledger_data($custid)
  {
  $query = $this->db->select("*")
                  ->from('returns')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->get()
                  ->result();
  return $query;  
}

public function sales_dcust_ledger_data($custid,$sdate,$edate)
  {
  $query = $this->db->select("*")
                  ->from('sales')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->where('saDate >=', $sdate)
                  ->where('saDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_dcu33st_ledger_data($custid,$sdate,$edate)
  {
  $query = $this->db->select("voucher_particular.*,vaucher.vuDate,vaucher.vuCode")
                  ->from('voucher_particular')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('caid',$id)
                  ->where('catype','L')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function return_dcust_ledger_data($custid,$sdate,$edate)
  {
  $query = $this->db->select("*")
                  ->from('returns')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->where('srDate >=', $sdate)
                  ->where('srDate <=', $edate)
                  ->get()
                  ->result();
  return $query;  
}

public function sales_mcust_ledger_data($custid,$month,$year)
  {
  $query = $this->db->select("*")
                  ->from('sales')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->where('MONTH(saDate)',$month)
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_mcus33t_ledger_data($custid,$month,$year)
  {
  $query = $this->db->select("voucher_particular.*,vaucher.vuDate,vaucher.vuCode")
                  ->from('voucher_particular')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('caid',$id)
                  ->where('catype','L')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function return_mcust_ledger_data($custid,$month,$year)
  {
  $query = $this->db->select("*")
                  ->from('returns')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->where('MONTH(srDate)',$month)
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function sales_ycust_ledger_data($custid,$year)
  {
  $query = $this->db->select("*")
                  ->from('sales')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->where('YEAR(saDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function voucher_yc33ust_ledger_data($custid,$year)
  {
  $query = $this->db->select("voucher_particular.*,vaucher.vuDate,vaucher.vuCode")
                  ->from('voucher_particular')
                  ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                  ->where('caid',$id)
                  ->where('catype','L')
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function return_ycust_ledger_data($custid,$year)
  {
  $query = $this->db->select("*")
                  ->from('returns')
                  ->where('custid',$custid)
                  ->where('custType','L')
                  ->where('YEAR(srDate)',$year)
                  ->get()
                  ->result();
  return $query;  
}

public function get_omanufacturer_data()
  {
  if($_SESSION['all_manufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('status','Approved')
                  ->where('manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_odmanufacturer_data($sdate,$edate)
  {
  if($_SESSION['all_manufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('mDate >=', $sdate)
                  ->where('mDate <=', $edate)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('mDate >=', $sdate)
                  ->where('mDate <=', $edate)
                  ->where('status','Approved')
                  ->where('manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_ommanufacturer_data($month,$year)
  {
  if($_SESSION['all_manufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('MONTH(mDate)',$month)
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('MONTH(mDate)',$month)
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->where('manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_oymanufacturer_data($year)
  {
  if($_SESSION['all_manufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('manufacturer')
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->where('manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_vmanufacturer_data()
  {
  if($_SESSION['all_vmanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('status','Approved')
                  ->where('m_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_vdmanufacturer_data($sdate,$edate)
  {
  if($_SESSION['all_vmanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('mDate >=', $sdate)
                  ->where('mDate <=', $edate)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('mDate >=', $sdate)
                  ->where('mDate <=', $edate)
                  ->where('status','Approved')
                  ->where('m_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_vmmanufacturer_data($month,$year)
  {
  if($_SESSION['all_vmanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('MONTH(mDate)',$month)
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('MONTH(mDate)',$month)
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->where('m_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_vymanufacturer_data($year)
  {
  if($_SESSION['all_vmanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('m_manufacturer')
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->where('m_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_otmanufacturer_data()
  {
  if($_SESSION['all_omanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('status','Approved')
                  ->where('o_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_otdmanufacturer_data($sdate,$edate)
  {
  if($_SESSION['all_omanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('mDate >=', $sdate)
                  ->where('mDate <=', $edate)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('mDate >=', $sdate)
                  ->where('mDate <=', $edate)
                  ->where('status','Approved')
                  ->where('o_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_otmmanufacturer_data($month,$year)
  {
  if($_SESSION['all_omanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('MONTH(mDate)',$month)
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('MONTH(mDate)',$month)
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->where('o_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_otymanufacturer_data($year)
  {
  if($_SESSION['all_omanufacture'] == 1)
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select("*")
                  ->from('o_manufacturer')
                  ->where('YEAR(mDate)',$year)
                  ->where('status','Approved')
                  ->where('o_manufacturer.regby',$_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

///////////////////////////////////////////////////// Costing Report //////////////////////////////////////////////////

public function get_costing_data()
  {
  if($_SESSION['all_costing'] == 1)
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->get()
                  ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.regby', $_SESSION['uid'])
                  ->get()
                  ->result();
    }
  return $query;  
}

public function get_dcosting_data($sdate,$edate,$product,$status)
  {
  if($_SESSION['all_costing'] == 1)
    {
  if($product == 'All'&& $status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.qutDate >=',$sdate)
                  ->where('quotation.qutDate <=',$edate)
                  ->get()
                  ->result();
    }
  else if($product == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                      ->from('quotation')
                      ->join('child_atype','child_atype.caid = quotation.custid','left')
                      ->join('products','products.pid = quotation.pid','left')
                      ->join('book_size','book_size.bsid = quotation.bSize','left')
                      ->where('quotation.qutDate >=',$sdate)
                      ->where('quotation.qutDate <=',$edate)
                      ->where('quotation.status',$status)
                      ->get()
                      ->result();
    }
  else if($status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.qutDate >=',$sdate)
                  ->where('quotation.qutDate <=',$edate)
                    ->where('quotation.pid',$product)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.qutDate >=',$sdate)
                  ->where('quotation.qutDate <=',$edate)
                    ->where('quotation.pid',$product)
                    ->where('quotation.status',$status)
                    ->get()
                    ->result();
    }
    }
  else
    {
  if($product == 'All'&& $status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.qutDate >=',$sdate)
                  ->where('quotation.qutDate <=',$edate)
                  ->where('quotation.regby', $_SESSION['uid'])
                  ->get()
                  ->result();
    }
  else if($product == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                      ->from('quotation')
                      ->join('child_atype','child_atype.caid = quotation.custid','left')
                      ->join('products','products.pid = quotation.pid','left')
                      ->join('book_size','book_size.bsid = quotation.bSize','left')
                      ->where('quotation.qutDate >=',$sdate)
                      ->where('quotation.qutDate <=',$edate)
                      ->where('quotation.status',$status)
                      ->where('quotation.regby', $_SESSION['uid'])
                      ->get()
                      ->result();
    }
  else if($status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.qutDate >=',$sdate)
                  ->where('quotation.qutDate <=',$edate)
                    ->where('quotation.pid',$product)
                    ->where('quotation.regby', $_SESSION['uid'])
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('quotation.qutDate >=',$sdate)
                  ->where('quotation.qutDate <=',$edate)
                    ->where('quotation.pid',$product)
                    ->where('quotation.status',$status)
                    ->where('quotation.regby', $_SESSION['uid'])
                    ->get()
                    ->result();
    }
    }
    
  return $query;  
}

public function get_mcosting_data($month,$year,$product,$status)
  {
  if($_SESSION['all_costing'] == 1)
    {
  if($product == 'All'&& $status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$month)
                  ->where('YEAR(quotation.qutDate)',$year)
                  ->get()
                  ->result();
    }
  else if($product == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$month)
                  ->where('YEAR(quotation.qutDate)',$year)
                      ->where('quotation.status',$status)
                      ->get()
                      ->result();
    }
  else if($status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$month)
                  ->where('YEAR(quotation.qutDate)',$year)
                    ->where('quotation.pid',$product)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$sdate)
                  ->where('YEAR(quotation.qutDate)',$edate)
                    ->where('quotation.pid',$product)
                    ->where('quotation.status',$status)
                    ->get()
                    ->result();
    }
    }
  else
    {
  if($product == 'All'&& $status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$month)
                  ->where('YEAR(quotation.qutDate)',$year)
                  ->where('quotation.regby', $_SESSION['uid'])
                  ->get()
                  ->result();
    }
  else if($product == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$month)
                  ->where('YEAR(quotation.qutDate)',$year)
                      ->where('quotation.status',$status)
                      ->where('quotation.regby', $_SESSION['uid'])
                      ->get()
                      ->result();
    }
  else if($status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$month)
                  ->where('YEAR(quotation.qutDate)',$year)
                    ->where('quotation.pid',$product)
                    ->where('quotation.regby', $_SESSION['uid'])
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('MONTH(quotation.qutDate)',$sdate)
                  ->where('YEAR(quotation.qutDate)',$edate)
                    ->where('quotation.pid',$product)
                    ->where('quotation.status',$status)
                    ->where('quotation.regby', $_SESSION['uid'])
                    ->get()
                    ->result();
    }
    }
  return $query;  
}

public function get_ycosting_data($year,$product,$status)
  {
  if($_SESSION['all_costing'] == 1)
    {
  if($product == 'All'&& $status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                  ->get()
                  ->result();
    }
  else if($product == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                      ->where('quotation.status',$status)
                      ->get()
                      ->result();
    }
  else if($status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                    ->where('quotation.pid',$product)
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                    ->where('quotation.pid',$product)
                    ->where('quotation.status',$status)
                    ->get()
                    ->result();
    }
    }
  else
    {
  if($product == 'All'&& $status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                  ->where('quotation.regby', $_SESSION['uid'])
                  ->get()
                  ->result();
    }
  else if($product == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                      ->where('quotation.status',$status)
                      ->where('quotation.regby', $_SESSION['uid'])
                      ->get()
                      ->result();
    }
  else if($status == 'All')
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                    ->where('quotation.pid',$product)
                    ->where('quotation.regby', $_SESSION['uid'])
                    ->get()
                    ->result();
    }
  else
    {
    $query = $this->db->select('
                          quotation.*,
                          child_atype.caid,
                          child_atype.cadetails,
                          products.pName,
                          book_size.bsName')
                  ->from('quotation')
                  ->join('child_atype','child_atype.caid = quotation.custid','left')
                  ->join('products','products.pid = quotation.pid','left')
                  ->join('book_size','book_size.bsid = quotation.bSize','left')
                  ->where('YEAR(quotation.qutDate)',$year)
                    ->where('quotation.pid',$product)
                    ->where('quotation.status',$status)
                    ->where('quotation.regby', $_SESSION['uid'])
                    ->get()
                    ->result();
    }
    }
  return $query;  
}

public function get_transaction_account_data()
  {
  $status = ['3','37','38'];
  $query = $this->db->select('*')
              ->from('child_atype')
              ->where_in('satid',$status)
              ->where('status','Active')
              ->get()
              ->result();

  return $query;  
}

public function total_customer()
  {
  $query = $this->db->select('*')
                ->from('child_atype')
                ->where('matid',4)
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function total_supplier()
  {
  $query = $this->db->select('*')
                ->from('child_atype')
                ->where('satid',9)
                ->get();

  $count_row = $query->num_rows();

  return $count_row;
}

public function get_svoucher_data($sid)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$sid)
                  ->where('catype','L')
                  ->get()
                  ->result();

  return $query;  
}

public function get_dsvoucher_data($sdate,$edate,$sid)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$sid)
                  ->where('catype','L')
                  ->where('vuDate >=', $sdate)
                  ->where('vuDate <=', $edate)
                  ->get()
                  ->result();

  return $query;  
}

public function get_msvoucher_data($month,$year,$sid)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$sid)
                  ->where('catype','L')
                  ->where('MONTH(vuDate)',$month)
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->result();

  return $query;  
}

public function get_ysvoucher_data($year,$sid)
  {
  $query = $this->db->select("vaucher.vuType,vaucher.vuDate,vaucher.vuCode,vaucher.notes,voucher_particular.*")
                  ->FROM('vaucher')
                  ->join('voucher_particular','voucher_particular.vuid = vaucher.vuid','left')
                  ->WHERE('voucher_particular.caid',$sid)
                  ->where('catype','L')
                  ->where('YEAR(vuDate)',$year)
                  ->get()
                  ->result();

  return $query;  
}

public function get_child_account_data($id)
  {
  $query = $this->db->select('*')
              ->from('child_atype')
              ->where('caid',$id)
              ->get()
              ->row();

  return $query;  
}

public function get_product_stock_details_data()
  {
//   $query = $this->db->select('
//                         stock.*,
//                         products.pName,
//                         products.pCode,
//                         products.rprice,
//                         products.sprice,
//                         company.compName')
//                 ->from('stock')
//                 ->join('products','products.pid = stock.pid','left')
//                 ->join('company','company.compid = stock.compid','left')
//                 ->get()
//                 ->result();
  $query = $this->db->select('*')
                ->from('products')
                ->get()
                ->result();
  return $query;  
}



}
