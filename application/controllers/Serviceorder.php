<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Serviceorder extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

// ========================
//  SERVICE ORDERS LIST
// ========================
public function index()
  {
  $data['title'] = 'Service Orders';
  
  $orders = $this->db->select('service_orders.*, products.pName, products.pCode, problem_types.problem_name')
                      ->from('service_orders')
                      ->join('products','products.pid = service_orders.pid','left')
                      ->join('problem_types','problem_types.pt_id = service_orders.pt_id','left')
                      ->where('service_orders.compid',$_SESSION['compid'])
                      ->order_by('service_orders.so_id','DESC')
                      ->get()
                      ->result();
  $data['orders'] = $orders;
  
  $this->load->view('serviceorder/service_list',$data);
}

// ========================
//  NEW SERVICE ORDER PAGE
// ========================
public function new_service()
  {
  $data['title'] = 'New Service Order';
  
  $data['problem_types'] = $this->db->get_where('problem_types',['status'=>'Active'])->result();
  $data['products'] = $this->pm->get_data('products',['status'=>'Active']);
  
  $this->load->view('serviceorder/new_service',$data);
}

// ========================
//  SAVE SERVICE ORDER
// ========================
public function save_service_order()
  {
  $info = $this->input->post();
  
  // Generate service order number
  $query = $this->db->select('so_id')
                ->from('service_orders')
                ->limit(1)
                ->order_by('so_id','DESC')
                ->get()->row();
  $sn = $query ? $query->so_id + 1 : 1;
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $service_no = 'SRV-'.$cn.sprintf("%'05d",$sn);
  
  $order = array(
    'compid'           => $_SESSION['compid'],
    'service_no'       => $service_no,
    'customer_name'    => $info['customer_name'],
    'customer_mobile'  => $info['customer_mobile'],
    'customer_address' => isset($info['customer_address']) ? $info['customer_address'] : '',
    'pid'              => ($info['pid'] > 0) ? $info['pid'] : null,
    'product_name'     => isset($info['product_name']) ? $info['product_name'] : '',
    'serial_no'        => isset($info['serial_no']) ? $info['serial_no'] : '',
    'pt_id'            => ($info['pt_id'] > 0) ? $info['pt_id'] : null,
    'problem_desc'     => isset($info['problem_desc']) ? $info['problem_desc'] : '',
    'service_date'     => $info['service_date'],
    'expected_date'    => !empty($info['expected_date']) ? $info['expected_date'] : null,
    'service_charge'   => isset($info['service_charge']) ? (float)$info['service_charge'] : 0,
    'technician'       => isset($info['technician']) ? $info['technician'] : '',
    'notes'            => isset($info['notes']) ? $info['notes'] : '',
    'status'           => 'Pending',
    'regby'            => $_SESSION['uid']
  );
  
  $result = $this->pm->insert_data('service_orders',$order);
  
  if($result){
    $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Service Order '.$service_no.' created successfully!</h4></div>'];
  } else {
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-ban"></i> Failed to create service order!</h4></div>'];
  }
  $this->session->set_userdata($sdata);
  redirect('serviceList');
}

// ========================
//  VIEW SERVICE ORDER
// ========================
public function view_service($id)
  {
  $data['title'] = 'Service Order Details';
  
  $data['order'] = $this->db->select('service_orders.*, products.pName, products.pCode, problem_types.problem_name')
                              ->from('service_orders')
                              ->join('products','products.pid = service_orders.pid','left')
                              ->join('problem_types','problem_types.pt_id = service_orders.pt_id','left')
                              ->where('service_orders.so_id',$id)
                              ->get()->row();
  
  if(!$data['order']){
    redirect('serviceList');
    return;
  }
  
  // Get spare parts
  $data['spare_parts'] = $this->db->select('service_spare_parts.*, products.pName, products.pCode')
                                    ->from('service_spare_parts')
                                    ->join('products','products.pid = service_spare_parts.pid','left')
                                    ->where('service_spare_parts.so_id',$id)
                                    ->get()->result();
  
  $data['problem_types'] = $this->db->get_where('problem_types',['status'=>'Active'])->result();
  $data['products'] = $this->pm->get_data('products',['status'=>'Active']);
  
  // Get linked warranty if exists
  $data['warranty_claim'] = null;
  if($data['order']->wc_id){
    $data['warranty_claim'] = $this->db->get_where('warranty_claims',['wc_id'=>$data['order']->wc_id])->row();
  }
  
  $this->load->view('serviceorder/view_service',$data);
}

// ========================
//  UPDATE SERVICE STATUS
// ========================
public function update_status()
  {
  $info = $this->input->post();
  $so_id = $info['so_id'];
  
  $update = array(
    'status' => $info['status'],
    'upby'   => $_SESSION['uid']
  );
  
  if($info['status'] == 'Completed'){
    $update['completed_date'] = date('Y-m-d');
  }
  
  if(isset($info['notes']) && $info['notes'] != ''){
    $update['notes'] = $info['notes'];
  }
  
  if(isset($info['service_charge'])){
    $update['service_charge'] = (float)$info['service_charge'];
  }
  
  if(isset($info['paid_amount'])){
    $update['paid_amount'] = (float)$info['paid_amount'];
  }
  
  if(isset($info['technician']) && $info['technician'] != ''){
    $update['technician'] = $info['technician'];
  }
  
  $where = array('so_id' => $so_id);
  $this->pm->update_data('service_orders',$update,$where);
  
  $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Service Order updated!</h4></div>'];
  $this->session->set_userdata($sdata);
  redirect('viewService/'.$so_id);
}

// ========================
//  ADD SPARE PART
// ========================
public function add_spare_part()
  {
  $info = $this->input->post();
  $so_id = $info['so_id'];
  
  $spare = array(
    'so_id'    => $so_id,
    'pid'      => $info['pid'],
    'quantity' => (float)$info['quantity'],
    'price'    => (float)$info['price'],
    'regby'    => $_SESSION['uid']
  );
  
  $result = $this->pm->insert_data('service_spare_parts',$spare);
  
  if($result){
    // Deduct stock for spare part
    $this->deduct_stock($info['pid'], (float)$info['quantity']);
    
    // Update total service charge
    $total = $this->db->select('SUM(price * quantity) as total')
                      ->from('service_spare_parts')
                      ->where('so_id',$so_id)
                      ->get()->row();
    
    $order = $this->db->get_where('service_orders',['so_id'=>$so_id])->row();
    $base_charge = $order ? $order->service_charge : 0;
    
    $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Spare part added! Stock deducted.</h4></div>'];
  } else {
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-ban"></i> Failed!</h4></div>'];
  }
  $this->session->set_userdata($sdata);
  redirect('viewService/'.$so_id);
}

// ========================
//  REMOVE SPARE PART
// ========================
public function remove_spare_part($ssp_id, $so_id)
  {
  // Get spare part info for stock reversal
  $spare = $this->db->get_where('service_spare_parts',['ssp_id'=>$ssp_id])->row();
  
  if($spare){
    // Reverse the stock deduction
    $product = $this->db->get_where('products',['pid'=>$spare->pid])->row();
    if($product){
      $new_stock = $product->showStockF + $spare->quantity;
      $this->db->update('products',['showStockF'=>$new_stock],['pid'=>$spare->pid]);
      
      // Add positive stock record
      $stock_data = array(
        'compid'     => $_SESSION['compid'],
        'pid'        => $spare->pid,
        'tquantity'  => $spare->quantity,
        'dtquantity' => 0,
        'regby'      => $_SESSION['uid']
      );
      $this->pm->insert_data('stock',$stock_data);
    }
    
    $this->pm->delete_data('service_spare_parts',['ssp_id'=>$ssp_id]);
  }
  
  $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Spare part removed! Stock reversed.</h4></div>'];
  $this->session->set_userdata($sdata);
  redirect('viewService/'.$so_id);
}

// ========================
//  STOCK DEDUCTION HELPER
// ========================
private function deduct_stock($pid, $qty)
  {
  $product = $this->db->get_where('products',['pid'=>$pid])->row();
  if($product){
    $new_stock = $product->showStockF - $qty;
    if($new_stock < 0) $new_stock = 0;
    $this->db->update('products',['showStockF'=>$new_stock],['pid'=>$pid]);
    
    $stock_data = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pid,
      'tquantity'  => -$qty,
      'dtquantity' => 0,
      'regby'      => $_SESSION['uid']
    );
    $this->pm->insert_data('stock',$stock_data);
  }
}

// ========================
//  DELETE SERVICE ORDER
// ========================
public function delete_service($id)
  {
  // Delete spare parts first
  $this->db->delete('service_spare_parts',['so_id'=>$id]);
  
  $where = array('so_id' => $id);
  $result = $this->pm->delete_data('service_orders',$where);
  
  if($result){
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-check"></i> Service Order deleted!</h4></div>'];
  } else {
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-ban"></i> Failed!</h4></div>'];
  }
  $this->session->set_userdata($sdata);
  redirect('serviceList');
}

// ========================
//  GET PRODUCT PRICE (AJAX)
// ========================
public function get_product_price()
  {
  $pid = $this->input->post('pid');
  $product = $this->db->get_where('products',['pid'=>$pid])->row();
  if($product){
    echo json_encode(['success'=>true, 'price'=>$product->pprice, 'name'=>$product->pName]);
  } else {
    echo json_encode(['success'=>false]);
  }
}

// ========================
//  QUICK ADD PROBLEM TYPE (AJAX)
// ========================
public function quick_add_problem_type()
  {
  $name = $this->input->post('name');
  if($name){
    $data = [
      'compid' => $_SESSION['compid'],
      'problem_name' => $name,
      'regby' => $_SESSION['uid']
    ];
    $id = $this->pm->insert_data('problem_types',$data);
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Problem type name required']);
  }
}

}
