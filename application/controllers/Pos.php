<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pos extends CI_Controller {

public function __construct() {
    parent::__construct();
    $this->load->model("prime_model","pm");
    $this->checkPermission();
}


########### Pos Sales start ##################################

public function index()
  {
  $other = array(
    'limit' => 30
        );
  $where = array(
    'compid' => $_SESSION['compid']
        );
  $data = [
    'title'    => 'Pos Sales',
    'company' => $this->pm->company_details(),
    'products' => $this->pm->get_data('products',$where),
    'sproduct' => $this->pm->get_data('products',$where,false,false,$other)
        ];

  $this->load->view('pos/pos_sales',$data);
}

public function get_pos_sale_details()
  {
  $id = $this->input->post('id');
  //$id = "P-SER00001";
 
  $where = array(
    'pCode' => $id,
    'compid' => $_SESSION['compid']
        );

  $products = $this->pm->get_data('products',$where);
  $str = '';
  
  foreach($products as $value)
    {
    $id = $value['pid'];
    $str.="<tr>
      <td>".$value['pName']."<input type='hidden' name='productID[]' value='".$value['pid']."' required ></td>
      <td><input type='text' class='form-control' onkeyup='getTotal(".$id.")' name='pices[]' id='quantity_".$value['pid']."' value='1' min='1' required ></td>
      <td><input type='text' class='form-control' onkeyup='getTotal(".$id.")' name='salePrice[]' id='tp_".$value['pid']."' value='".$value['sprice']."' required ></td>
      <td><input type='text' class='form-control totalPrice'  name='tPrice[]' id='totalPrice_".$value['pid']."' value='".$value['sprice']."' required readonly ></td>
      <td><span class='item_remove btn btn-danger btn-xs' onclick='deleteProduct(this)' >X</span></td>
      </tr>";
    }
  //var_dump($str); exit();
  echo json_encode($str);
}

public function save_pos_sale()
  {
  $info = $this->input->post();
  
   $query = $this->db->select('invoice')
                  ->from('sales')
                  ->where('compid',$_SESSION['compid'])
                  ->limit(1)
                  ->order_by('said','DESC')
                  ->get()
                  ->row();
    if($query)
        {
        $sn = substr($query->invoice,7)+1;
        }
    else
        {
        $sn = 1;
        }
    
    $cn = strtoupper(substr($_SESSION['compname'],0,3));
    $pc = sprintf("%'05d", $sn);

    $cusid = 'INV-'.$cn.$pc;

   //var_dump($due); exit();
    $sale = array(
        'compid'         => $_SESSION['compid'],
        'invoice'        => $cusid,
        'saDate'         => date('Y-m-d'),
        'custid'         => $info['custid'],
        'tAmount'        => $info['nAmount'],
        'pAmount'        => $info['totalprice'],
        'dAmount'        => $info['dAmount'],
        'discount'       => $info['discount'],           
        // 'discountType'   => $info['disType'],
        'disAmount'      => $info['disAmount'],
        'sCost'          => $info['sCost'],   
        'vCost'          => $info['vCost'],
        // 'vType'          => $info['vType'],           
        'vAmount'        => $info['vAmount'],
        'accountType'    => $info['accountType'],
        'accountNo'      => $info['accountNo'],
        'status'         => 2,             
        'regby'          => $_SESSION['uid']
            );
            
  $sid = $this->pm->insert_data('sales',$sale);
  //var_dump($pid);exit();

  $pid = $info['productID'];
  //var_dump($prid);exit();
  $length = count($pid);
    //var_dump($length);exit();
  for ($i = 0; $i < $length; $i++)
    {
    $data = array(
      'said'       => $sid,
      'pid'        => $info['productID'][$i],                       
      'quantity'   => $info['pices'][$i],
      'sprice'     => $info['salePrice'][$i],
      'tPrice' => $info['tPrice'][$i],
      'regby'      => $_SESSION['uid']
          );
    //var_dump($data);exit();
    $proid = $info['productID'][$i];

    $this->pm->insert_data('sale_product',$data);

    $pid = $info['productID'][$i];
    $aid = $_SESSION['compid'];

    $swhere = array(
        'pid' => $pid,
        'compid' => $aid
                );

    $stpd = $this->pm->get_data('stock',$swhere);

    $this->pm->delete_data('stock',$swhere);

    if($stpd)
        {
        $tquantity = $stpd[0]['totalPices']-($info['pices'][$i]);
        }
    else{
        $tquantity = '-'.($info['pices'][$i]);
        }

    $stock_info = array(
        'compid'     => $_SESSION['compid'],
        'pid'    => $info['productID'][$i],
        'totalPices' => $tquantity,
        'regby'      => $_SESSION['uid']
                );
    //var_dump($stock_info);    
    $result = $this->pm->insert_data('stock',$stock_info);  
    }
  if($result)
    {
    redirect('printPSale/'.$sid);
    }
  else
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> something is error !</h4>
        </div>'
            ];
    
    $this->session->set_userdata($sdata);
    redirect('posSales');
    }
}


public function pos_sales_details($sid)
  {
  $pid = $sid;
  $data = [
    'title'   => 'Sales',
    'company' => $this->pm->company_details(),
    'sales'   => $this->pm->get_salesdata($pid),
    'salesp'  => $this->pm->get_sales_products_data($pid)
      ];
  
  $this->load->view('pos/view_pos_sales',$data);
}
########### Pos Sales End   ##################################
public function get_sale_customer()
    {
        $other = array(
            'order_by' => 'custid',
        );
        $where = array(
            'compid' => $_SESSION['compid'],
        );
        $section = $this->pm->get_data('customers', $where, false, false, $other);
        $someJSON = json_encode($section);
        echo $someJSON;
    }




}