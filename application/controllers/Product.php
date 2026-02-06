<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Product extends CI_Controller {

public function __construct(){
  parent::__construct();       
  $this->load->model("prime_model",'pm');            
  // $this->checkPermission();  
  $this->load->library('PHPExcel');
  $this->load->library('excel');
  $this->load->library('zend');
  $this->zend->load('Zend/Barcode');
  $this->load->library('ciqrcode');
}

public function index()
  {
  $data['title'] = 'All Products'; 
  $data['type'] = 'Product';

  $other = array(
   'order_by' => 'pid',
   'join'     => 'left' 
        );
  $field = array(
    'products'   => 'products.*',
    'categories' => 'categories.catName',
    'sub_category' => 'sub_category.scatName',
    'sma_units'  => 'sma_units.untName',
    'brands'     => 'brands.brand_name'
        );
  $join = array(
    'categories' => 'categories.catid = products.catid',
    'sub_category' => 'sub_category.scatid = products.scatid',
    'sma_units'  => 'sma_units.untid = products.untid',
    'brands'     => 'brands.brand_id = products.brand_id'
        );

  $data['product'] = $this->pm->get_data('products',false,$field,$join,$other);

  $uwhere = array(
    'status' => 'Active'
        );

  $data['category'] = $this->pm->get_data('categories',$uwhere);
  $data['unit'] = $this->pm->get_data('sma_units',$uwhere);
  $data['company'] = $this->pm->get_data('company',$uwhere);
    
  $this->load->view('products/product',$data);
}

public function add_product_page()
  {
  $data['title'] = 'Add Product';
  
  $uwhere = array('status' => 'Active');
  $data['category'] = $this->pm->get_data('categories',$uwhere);
  $data['unit'] = $this->pm->get_data('sma_units',$uwhere);
  $data['brands'] = $this->pm->get_data('brands',$uwhere);
  
  // Generate next product code
  $query = $this->db->select('pid')
                    ->from('products')
                    ->where('compid',$_SESSION['compid'])
                    ->limit(1)
                    ->order_by('pid','DESC')
                    ->get()
                    ->row();
  if($query){
    $sn = $query->pid+1;
  } else {
    $sn = 1;
  }
  $pc = sprintf("%'04d",$sn);
  $data['next_code'] = 'KKML-F-'.$pc;
    
  $this->load->view('products/add_product',$data);
}

public function row_product_list()
  {
  $data['title'] = 'Raw Products'; 
  $data['type'] = 'Raw Product';
  
  $where = array(
    'products.ptid' => 1
        );
  $other = array(
   'order_by' => 'pid',
   'join'     => 'left' 
        );
  $field = array(
    'products'   => 'products.*',
    'categories' => 'categories.catName',
    'sub_category' => 'sub_category.scatName',
    'sma_units'  => 'sma_units.untName',
    'brands'     => 'brands.brand_name'
        );
  $join = array(
    'categories' => 'categories.catid = products.catid',
    'sub_category' => 'sub_category.scatid = products.scatid',
    'sma_units'  => 'sma_units.untid = products.untid',
    'brands'     => 'brands.brand_id = products.brand_id'
        );

  $data['product'] = $this->pm->get_data('products',$where,$field,$join,$other);

  $uwhere = array(
    'status' => 'Active'
        );

  $data['category'] = $this->pm->get_data('categories',$uwhere);
  $data['unit'] = $this->pm->get_data('sma_units',$uwhere);
    
  $this->load->view('products/product', $data);
}

public function finish_product_list()
  {
  $data['title'] = 'Finish Products'; 
  $data['type'] = 'Finish Product';
  
  $where = array(
    'products.ptid' => 2
        );
  $other = array(
   'order_by' => 'pid',
   'join'     => 'left' 
        );
  $field = array(
    'products'   => 'products.*',
    'categories' => 'categories.catName',
    'sub_category' => 'sub_category.scatName',
    'sma_units'  => 'sma_units.untName',
    'brands'     => 'brands.brand_name'
        );
  $join = array(
    'categories' => 'categories.catid = products.catid',
    'sub_category' => 'sub_category.scatid = products.scatid',
    'sma_units'  => 'sma_units.untid = products.untid',
    'brands'     => 'brands.brand_id = products.brand_id'
        );

  $data['product'] = $this->pm->get_data('products',$where,$field,$join,$other);

  $uwhere = array(
    'status' => 'Active'
        );

  $data['category'] = $this->pm->get_data('categories',$uwhere);
  $data['unit'] = $this->pm->get_data('sma_units',$uwhere);
    
  $this->load->view('products/product',$data);
}

public function get_subcategory_data()
  {
  $section = $this->pm->get_subcategory_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function quick_add_brand()
  {
  $name = $this->input->post('name');
  if($name){
    $data = [
      'compid' => $_SESSION['compid'],
      'brand_name' => $name,
      'regby' => $_SESSION['uid']
    ];
    $id = $this->pm->insert_data('brands',$data);
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Brand name required']);
  }
}

public function quick_add_category()
  {
  $name = $this->input->post('name');
  if($name){
    $data = [
      'compid' => $_SESSION['compid'],
      'catName' => $name,
      'regby' => $_SESSION['uid']
    ];
    $id = $this->pm->insert_data('categories',$data);
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Category name required']);
  }
}

public function quick_add_subcategory()
  {
  $name = $this->input->post('name');
  $catid = $this->input->post('catid');
  if($name && $catid){
    $data = [
      'compid' => $_SESSION['compid'],
      'catid' => $catid,
      'scatName' => $name,
      'regby' => $_SESSION['uid']
    ];
    $id = $this->pm->insert_data('sub_category',$data);
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Subcategory name and category required']);
  }
}

public function quick_add_unit()
  {
  $name = $this->input->post('name');
  if($name){
    $data = [
      'compid' => $_SESSION['compid'],
      'untName' => $name,
      'regby' => $_SESSION['uid']
    ];
    $id = $this->pm->insert_data('sma_units',$data);
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Unit name required']);
  }
}

public function save_product()
  {
  $info = $this->input->post();
    //var_dump('hello'); exit();
  $config['upload_path'] = './upload/product/';
  $config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG';
  $config['max_size'] = 0;
  $config['max_width'] = 0;
  $config['max_height'] = 0;

  $this->load->library('upload', $config);
  $this->upload->initialize($config);
    
  if($this->upload->do_upload('userfile'))
    {
    $img = $this->upload->data('file_name');
    }
  else
    {
    $img = '';
    }
    //var_dump($img); exit();
    
  if($info['category'] == 'newCategory')
    {
    $cdata = [
      'compid'  => $_SESSION['compid'],
      'catName' => $info['newCategory'],
      'regby'   => $_SESSION['uid']
            ];
       
    $catdata = $this->pm->insert_data('categories',$cdata);

    $catid = $catdata;
    }
  else
    {
    $catid = $info['category'];
    }

  if($info['unit'] == 'newUnit')
    {
    $udata = [
      'compid'  => $_SESSION['compid'],
      'untName' => $info['newUnit'],
      'regby'   => $_SESSION['uid']
            ];
   
    $utdata = $this->pm->insert_data('sma_units',$udata);

    $utid = $utdata;
    }
  else
    {
    $utid = $info['unit'];
    }

    // $query = $this->db->select('pid')
    //               ->from('products')
    //               ->where('compid',$_SESSION['compid'])
    //               ->limit(1)
    //               ->order_by('pid','DESC')
    //               ->get()
    //               ->row();
    // if($query)
    //     {
    //     $sn = $query->pid+1;
    //     }
    // else
    //     {
    //     $sn = 1;
    //     }

    // // $cn = strtoupper(substr($_SESSION['compname'],0,3));
    // $pc = sprintf("%'04d",$sn);

    // $cusid = 'KKML-'.$pc;
    // $data['customID'] = $cusid;
    //var_dump($cusid); exit();
    $inCode = $this->db->select('pCode')->from('products')->where('pCode',$info['pCode'])->get()->row();
    
    if($inCode)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> This Product Code Already Exists !</h4>
            </div>'
                ];
        }
    else
        {
            
  // Handle warranty period
  $warranty_text = '';
  if(!empty($info['warranty_value']) && !empty($info['warranty_unit'])){
    $warranty_text = $info['warranty_value'].' '.$info['warranty_unit'];
  }

  $data = [
    'compid'   => $_SESSION['compid'],
    'pCode'    => $info['pCode'],
    'pName'    => $info['pName'],
    'catid'    => $catid,
    'scatid'    => isset($info['scategory']) ? $info['scategory'] : 0,
    'brand_id' => isset($info['brand']) ? $info['brand'] : NULL,
    'untid'    => $utid,
    'pprice'   => $info['pprice'],
    //'pVat'     => $info['pvat'],
    'ptid'     => $info['ptype'],
    'rprice'   => $info['rprice'],
    'sprice'   => $info['sprice'],
    'alertq'   => $info['alertq'],
    'showStock'   => $info['showStock'],
    'showStockR'   => isset($info['showStockR']) ? $info['showStockR'] : 0,
    'showStockF'   => isset($info['showStockF']) ? $info['showStockF'] : 0,
    'warranty' => $warranty_text,
    'warranty_period' => $warranty_text,
    'image'    => $img,
    'regby'    => $_SESSION['uid']
        ];
    //var_dump($productID); exit();
       
  $result = $this->pm->insert_data('products',$data);
//   var_dump($result);die;
  
  if(isset($info['showStock']) > 0){
      $swhere = array(
                  'compid' => 6,
                  'pid'    => $result
                );
    $info['showStock'];
    
    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);
  if($stpd)
      {
      $tquantity = $stpd[0]['tquantity'] + $info['showStock'];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $info['showStock'];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => 6,
      'pid'        => $result,
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
    //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);
  }
  if(isset($info['showStockR']) > 0){
      $swhere = array(
                  'compid' => 7,
                  'pid'    => $result
                );
    $stockQty = $info['showStockR'];
    $store = 7;
  }
  elseif($info['showStockF'] > 0){
      $swhere = array(
                  'compid' => 4,
                  'pid'    => $result
                );
    $stockQty = $info['showStockF'];
    $store = 4;
  }
  else{
      $swhere = '';
      $stockQty = '';
      $store = '';
  }
  $stpd = $this->pm->get_data('stock',$swhere);
  $this->pm->delete_data('stock',$swhere);
  if($stpd)
      {
      $tquantity = $stpd[0]['tquantity'] + $stockQty;
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $stockQty;
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $store,
      'pid'        => $result,
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
    //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);  

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Product / Service added Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
        }
  $this->session->set_userdata($sdata);
  redirect('Product');
}

public function view_product($id)
  {
  $data['title'] = 'Products'; 

  $where = array(
   'pid' => $id  
        );
  $other = array(
   'join' => 'left' 
        );
  $field = array(
    'products'   => 'products.*',
    'categories' => 'categories.catName',
    'sma_units'  => 'sma_units.untName'
        );
  $join = array(
    'categories' => 'categories.catid = products.catid',
    'sma_units'  => 'sma_units.untid = products.untid'
        );

  $product = $this->pm->get_data('products',$where,$field,$join,$other);
  $data['product'] = $product[0];

  $this->load->view('products/productView',$data);
}

public function edit_products($id)
  {
  $data['title'] = 'Products';

  $where = array(
    'status' => 'Active'
        );

  $data['category'] = $this->pm->get_data('categories',$where);
  $data['scategory'] = $this->pm->get_data('sub_category',$where);
  $data['unit'] = $this->pm->get_data('sma_units',$where);

  $pwhere = array(
    'pid' => $id
        );

  $product = $this->pm->get_data('products',$pwhere);
  $data['product'] = $product[0];
    //var_dump($data['unit']);
  $this->load->view('products/edit_product',$data);
}

public function update_product()
  {
  $info = $this->input->post();
  $pid = $info['pid'];
    //var_dump($pid); exit();
  $config['upload_path'] = './upload/product/';
  $config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG';
  $config['max_size'] = 0;
  $config['max_width'] = 0;
  $config['max_height'] = 0;

  $this->load->library('upload',$config);
  $this->upload->initialize($config);

  if($this->upload->do_upload('userfile'))
    {
    $img = $this->upload->data('file_name');
    }
  else
    {
    $pimg = $this->db->select('image')->from('products')->where('pid',$pid)->get()->row();
    if($pimg)
      {
      $img = $pimg->image;
      }
    else
      {
      $img = '';
      }
    }  

  $info = [
    'pName'    => $info['pName'],
    'pCode'    => $info['pCode'],
    'catid'    => $info['category'],
    'scatid'    => $info['scategory'],
    'untid'    => $info['unit'],
    'pprice'   => $info['pprice'],
    //'pVat'     => $info['pvat'],
    'ptid'     => $info['ptype'],
    'rprice'   => $info['rprice'],
    'sprice'   => $info['sprice'],
    'alertq' => $info['alertq'],
    'showStock'   => $info['showStock'],
    'showStockR'   => $info['showStockR'],
    'showStockF'   => $info['showStockF'],
    'warranty' => $info['warranty'],
    'image'    => $img,
    'upby'     => $_SESSION['uid']
            ];
    //var_dump($info); exit();
  $where = array(
    'pid' => $pid
        );
    //var_dump($where); exit();
  $previous = $this->pm->get_data('products', $where);
  $result = $this->pm->update_data('products',$info,$where);
  
  if($info['showStock'] >= 0){
      $swhere = array(
                  'compid' => 6,
                  'pid'    => $previous[0]['pid']
                );
    
    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);
  if($stpd)
      {
      $tquantity = $stpd[0]['tquantity'] - $previous[0]['showStock'] + $info['showStock'];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $info['showStock'];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => 6,
      'pid'        => $previous[0]['pid'],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
    //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);
  }
  if($info['showStockR'] >= 0){
      $swhere = array(
                  'compid' => 7,
                  'pid'    => $previous[0]['pid']
                );
    $stockQty = $info['showStockR'];
    $store = 7;
    
    $stpd = $this->pm->get_data('stock',$swhere);
//   var_dump($swhere, $stockQty, $store, $previous[0]['showStock']);
  $this->pm->delete_data('stock',$swhere);
  if($stpd)
      {
      $tquantity = $stpd[0]['tquantity'] - $previous[0]['showStockR'] + $stockQty;
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $stockQty;
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $store,
      'pid'        => $previous[0]['pid'],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
    //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);
  }
  if($info['showStockF'] >= 0){
    $swhere = array(
                  'compid' => 4,
                  'pid'    => $previous[0]['pid']
                );
    $stockQty = $info['showStockF'];
    $store = 4;
    
    $stpd = $this->pm->get_data('stock',$swhere);
//   var_dump($swhere, $stockQty, $store, $previous[0]['showStock']);exit();
  $this->pm->delete_data('stock',$swhere);
  if($stpd)
      {
      $tquantity = $stpd[0]['tquantity'] - $previous[0]['showStockF'] + $stockQty;
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $stockQty;
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $store,
      'pid'        => $previous[0]['pid'],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
    //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);
  }
  else{
      $swhere = 0;
      $stockQty = 0;
      $store = 0;
  }
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Product / Service updated Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Product');
}

public function delete_products($pid)
  {
  $where = array(
    'pid' => $pid
        );
    //var_dump($where); exit();
  $result = $this->pm->delete_data('products',$where);
  $this->pm->delete_data('stock',$where);
  $this->pm->delete_data('store_product',$where);
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Product / Service delete Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Product');
}

public function save_product_store()
  {
  $info = $this->input->post();

  $swhere = array(
    'compid' => $info['compid'],
    'pid' => $info['product']
            );

  $stpd = $this->pm->get_data('stock',$swhere);

  $this->pm->delete_data('stock',$swhere);

  if($stpd)
    {
    $tqnt = $stpd[0]['tquantity']+$info['quantity'];
    $dtqnt = $stpd[0]['dtquantity'];
    }
  else
    {
    $tqnt = $info['quantity'];
    $dtqnt = 0;
    }

  $data = [
    'compid'     => $info['compid'],
    'pid'        => $info['product'],
    'tquantity'  => $tqnt,
    'dtquantity' => $dtqnt,
    'regby'      => $_SESSION['uid']
            ];
    //var_dump($productID); exit();
  $result = $this->pm->insert_data('stock',$data);

  $pdata = [
    'compid'   => $info['compid'],
    'pid'      => $info['product'],
    'quantity' => $info['quantity'],
    'notes'    => $info['notes'],
    'regby'    => $_SESSION['uid']
            ];
    //var_dump($productID); exit();
  $this->pm->insert_data('store_product',$pdata);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Product Stored Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Product');
}

public function create_product_barcode($id)
  {
  $data['title'] = 'Product / Service';

  if(isset($_GET['search']))
    {
    $nopack = $_GET['nopack'];
    $data['nopack'] = $nopack;
    $data['product'] = $id;
    $data['pType'] = $_GET['pType'];

    $where = array(
      'pid' => $id
          );

    $data['product'] = $this->pm->get_data('products',$where);
    }
  else
    {
    $where = array(
      'pid' => $id
          );

    $data['product'] = $this->pm->get_data('products',$where);
    }
    //var_dump($data['products']); exit();
  $this->load->view('products/product_barcode',$data);
}

public function create_product_qrcode($id)
  {
  $data['title'] = 'Product / Service';

  if(isset($_GET['search']))
    {
    $nopack = $_GET['nopack'];
    $data['nopack'] = $nopack;
    $data['product'] = $id;

    $where = array(
      'pid' => $id
          );

    $data['product'] = $this->pm->get_data('products',$where);
    }
  else
    {
    $where = array(
      'pid' => $id
          );

    $data['product'] = $this->pm->get_data('products',$where);
    }
    //var_dump($data['products']); exit();
  $this->load->view('products/product_qrcode',$data);
}

public function product_reports()
  {
  $data['title'] = 'Stock Report';
  $data['category'] = $this->pm->get_data('categories',false);
  $data['wcompany'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $stid = $_GET['sType'];
    if($stid == 1)
      {
      $catid = $_GET['category'];
      $scatid = $_GET['scategory'];
            
      $data['stock'] = $this->pm->get_product_sstock_data($catid,$scatid);
      $data['sType'] = 0;
      
      $where = array(
        'catid' => $catid
            );
      $category = $this->pm->get_data('categories',$where);
      $data['cat'] = $category[0];
      }
    else
      {
      $catid = $_GET['ptype'];
      $data['sType'] = $catid;
      $data['stock'] = $this->pm->get_product_ptype_sstock_data($catid);
      }
    }
  else
    {
    $data['stock'] = $this->pm->get_product_stock_data();
    }
    //var_dump($data['company']); exit();
  $this->load->view('products/product_report',$data);
}

public function product_details_report()
  {
  $data['title'] = 'Details Report';
    
  $data['category'] = $this->pm->get_data('categories',false);
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $stid = $_GET['sType'];
    if($stid == 1)
      {
      $catid = $_GET['category'];
      $scatid = $_GET['scategory'];
            
      $data['stock'] = $this->pm->get_product_sstock_data($catid,$scatid);
      $data['sType'] = 0;
      
      $where = array(
        'catid' => $catid
            );
      $category = $this->pm->get_data('categories',$where);
      $data['cat'] = $category[0];
      }
    else
      {
      $catid = $_GET['ptype'];
      $data['sType'] = $catid;
      $data['stock'] = $this->pm->get_product_ptype_sstock_data($catid);
      }
    }
  else
    {
    $data['stock'] = $this->pm->get_product_stock_data();
    }
    //var_dump($data['products']); exit();
  $this->load->view('products/product_details',$data);
}


public function save_damage_product()
  {
  $info = $this->input->post();

  $swhere = array(
    'pid' => $info['product']
            );

  $stpd = $this->pm->get_data('stock',$swhere);
  $this->pm->delete_data('stock',$swhere);

  if($stpd)
    {
    $tquantity = $stpd[0]['tquantity']-$info['quantity'];
    $dtqnt = $stpd[0]['dtquantity']+$info['quantity'];
    }
  else
    {
    $tquantity = '-'.$info['quantity'];
    $dtqnt = $info['quantity'];
    }

  $stock = [
    'compid'     => $_SESSION['compid'],
    'pid'        => $info['product'],
    'remark'        => $info['remark'],
    'tquantity'  => $tquantity,
    'dtquantity' => $dtqnt,
    'regby'      => $_SESSION['uid']
            ];
    //var_dump($productID); exit();
  $result = $this->pm->insert_data('stock',$stock);
    
  $dproduct = [
    'compid'   => $_SESSION['compid'],
    'pid'      => $info['product'],
    'quantity' => $info['quantity'],
    'regby'    => $_SESSION['uid']
            ];
    //var_dump($productID); exit();
  $this->pm->insert_data('ds_product',$dproduct);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Damage / Service Product Store Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Product');
}

public function damage_product_report()
  {
  $data['title'] = 'Damage Stock Report';
    
  $data['category'] = $this->pm->get_data('categories',false);

  if(isset($_GET['search']))
    {
    $stid = $_GET['sType'];
    if($stid == 1)
      {
      $catid = $_GET['category'];
            
      $data['stock'] = $this->pm->get_damage_product_sstock_data($catid);
      $data['sType'] = 0;
      }
    else
      {
      $catid = $_GET['ptype'];
      $data['sType'] = $catid;
      $data['stock'] = $this->pm->get_damage_product_ptype_sstock_data($catid);
      }
    }
  else
    {
    $data['stock'] = $this->pm->get_damage_product_stock_data();
    }
    //var_dump($data['products']); exit();
  $this->load->view('products/damage_report',$data);
}

public function low_product_stock_reports()
  {
  $data['title'] = 'Stock Report'; 

  $where = array(
    'stock.compid' => $_SESSION['compid'],
        );
  $field = array(
    'stock' => 'stock.*',
    'products' => 'products.pName,products.pCode,products.pprice,products.alertq'
        );
  $join = array(
    'products' => 'products.pid = stock.pid'
        );

    $all_stock = $this->pm->get_data('stock', $where, $field, $join);
    $low_stock = array();

    foreach ($all_stock as $stock) {
        if ($stock['tquantity'] < $stock['alertq']) {
            $low_stock[] = $stock;
        }
    }

    $data['stock'] = $low_stock;
    $data['company'] = $this->pm->company_details();

    // Add this line to get the count of low stock products
    $data['low_stock_count'] = count($low_stock);

    $this->session->set_userdata('low_stock_count', $data['low_stock_count']);

    $this->load->view('products/low_product_stock', $data);
}

public function export_action()
  {
  $this->load->library("excel");
  $object = new PHPExcel();

  $object->setActiveSheetIndex(0);

  $table_columns = array("Product Name", "Product Code", "Category", "Units", "Purchase Price", "Sale Price");

  $column = 0;

  foreach($table_columns as $field)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
    $column++;
    }

  $product_data = $this->pm->product_fetch_data($_SESSION['compid']);
    //print_r($product_data); exit();
  $excel_row = 2;

  foreach($product_data as $row)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row->productName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row->productcode);
    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row->categoryID);
    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row->unit);
    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row->pprice);
    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->sprice);
    $excel_row++;
    }

    //$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel2007');
  $object->getActiveSheet()->setTitle('Products');

    //Save ke .xlsx, kalau ingin .xls, ubah 'Excel2007' menjadi 'Excel5'
  $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel2007');

  header("Last-Modified: ".gmdate("D, d M Y H:i:s") . " GMT");
  header("Cache-Control: no-store, no-cache, must-revalidate");
  header("Cache-Control: post-check=0, pre-check=0", false);
  header("Pragma: no-cache");
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    // header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="Products Data.xls"');
  ob_end_clean();
  $object_writer->save('php://output');
}

public function excel_import()
  {
  if(isset($_FILES["file"]["name"]))
    {
    $path = $_FILES["file"]["tmp_name"];
    $object = PHPExcel_IOFactory::load($path);
    foreach($object->getWorksheetIterator() as $worksheet)
      {
      $highestRow = $worksheet->getHighestRow();
      $highestColumn = $worksheet->getHighestColumn();
      for($row=2; $row<=$highestRow; $row++)
        {
        $productName = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
        $categoryID = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
        $units = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
        $pprice = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
        $sprice = $worksheet->getCellByColumnAndRow(4, $row)->getValue();

        $query = $this->db->select('pid')
                      ->from('products')
                      //->where('compid',$_SESSION['compid'])
                      ->limit(1)
                      ->order_by('pid','DESC')
                      ->get()
                      ->row();
        if($query)
          {
          $sn = $query->pid+1;
          }
        else
          {
          $sn = 1;
          }

        $cn = strtoupper(substr($_SESSION['compname'],0,3));
        $pc = sprintf("%'05d",$sn);

        $cusid = 'P-'.$cn.$pc;

        $data[] = array(
          'compid'      => $_SESSION['compid'],
          'productName' => $productName,
          'productcode' => $cusid,
          'categoryID'  => $categoryID,
          'unit'        => $units,
          'pprice'      => $pprice,
          'sprice'      => $sprice,
          'regby'       => $_SESSION['uid']
                  );
        }
      }
            
    $result = $this->pm->insert_product_data($data);
        
    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Product import Successfully !</h4>
          </div>'
              ];  
      }
    else
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-ban"></i> Failed !</h4>
          </div>'
              ];
      }
    $this->session->set_userdata($sdata);
    }   
}

public function stock_product_export()
  {
  $this->load->library("excel");
  $object = new PHPExcel();

  $object->setActiveSheetIndex(0);

  $table_columns = array("Product Name","Product Code","Category","Units","Purchase Price","Sale Price","In Quantity","Out Quantity","Stock","Damage Stock","Stock Sale Price","Stock Purchase Price");

  $column = 0;

  foreach($table_columns as $field)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
    $column++;
    }

  $product_data = $this->pm->get_product_stock_data();
    //print_r($product_data); exit();
  $excel_row = 2;

  foreach($product_data as $row)
    {
    $cat = $this->db->select("categoryName")->from('categories')->where('categoryID',$row->categoryID)->get()->row();
    $unt = $this->db->select("unitName")->from('sma_units')->where('id',$row->unit)->get()->row();
    
    $pp = $this->db->select("SUM(purchase_product.quantity) as tpq,purchase.compid")
                ->from('purchase_product')
                ->join('purchase','purchase.purchaseID = purchase_product.purchaseID','left')
                ->where('productID',$row->product)
                ->group_by('purchase_product.purchaseID')
                ->get()
                ->row();

    $spp = $this->db->select("SUM(sale_product.quantity) as tsq,sales.compid")
                ->from('sale_product')
                ->join('sales','sales.saleID = sale_product.saleID','left')
                ->where('productID',$row->product)
                ->group_by('sale_product.saleID')
                ->get()
                ->row();
  
    $rp = $this->db->select("SUM(returns_product.quantity) as trq,returns.compid")
                ->from('returns_product')
                ->join('returns','returns.returnId = returns_product.rt_id','left')
                ->where('productID',$row->product)
                ->group_by('returns_product.rt_id')
                ->get()
                ->row();
      
    $rpp = $this->db->select("SUM(quantity) as trq")
                ->from('preturns_product')
                ->where('product',$row->product)
                ->get()
                ->row();
    if($pp){ $tpq = $pp->tpq; } else{ $tpq = 0; }
    if($rpp){ $trq = $rpp->trq; } else{ $trq = 0; }
    if($spp){ $tsq = $spp->tsq; } else{ $tsq = 0; }
    if($rp){ $trpq = $rp->trq; } else{ $trpq = 0; }
        
    $tiq = $tpq-$trq;
    $toq = $tsq-$trpq;
    $ssa = $row->totalPices*$row->sprice;
    $spa = $row->totalPices*$row->pprice;
                          
    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row->productName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row->productcode);
    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $cat->categoryName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $unt->unitName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row->pprice);
    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->sprice);
    $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $tiq);
    $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $toq);
    $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row->totalPices);
    $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row->dtquantity);
    $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $ssa);
    $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $spa);
    $excel_row++;
    }
    //$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel2007');
  $object->getActiveSheet()->setTitle('Products');
    //Save ke .xlsx, kalau ingin .xls, ubah 'Excel2007' menjadi 'Excel5'
  $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel2007');

  header("Last-Modified: ".gmdate("D, d M Y H:i:s") . " GMT");
  header("Cache-Control: no-store, no-cache, must-revalidate");
  header("Cache-Control: post-check=0, pre-check=0", false);
  header("Pragma: no-cache");
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    // header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="Products Stock.xls"');
  ob_end_clean();
  $object_writer->save('php://output');
}

public function closing_inventory_report()
  {
  $data['title'] = 'Closing Inventory Report';

  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if($report == 'dailyReports')
      {
      $sdate = date("Y-m-d", strtotime($_GET['sdate']));
      $edate = date("Y-m-d", strtotime($_GET['edate']));
      $data['sdate'] = $sdate;
      $data['edate'] = $edate;
      $data['report'] = $report;

      $data['product'] = $this->pm->get_dclosing_products_data($sdate,$edate);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
            //var_dump($data['month']); exit();
      if($month == 01)
        {
        $name = 'January';
        }
      else if($month == 02)
        {
        $name = 'February';
        }
      else if($month == 03)
        {
        $name = 'March';
        }
     else if($month == 04)
        {
        $name = 'April';
        }
      else if($month == 05)
        {
        $name = 'May';
        }
      else if($month == 06)
        {
        $name = 'June';
        }
      else if($month == 07)
        {
        $name = 'July';
        }
      else if($month == 8)
        {
        $name = 'August';
        }
      else if($month == 9)
        {
        $name = 'September';
        }
      else if($month == 10)
        {
        $name = 'October';
        }
      else if($month == 11)
        {
        $name = 'November';
        }
      else
        {
        $name = 'December';
        }
      $data['name'] = $name;
      $data['report'] = $report;

      $data['product'] = $this->pm->get_mclosing_products_data($month,$year);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;

      $data['product'] = $this->pm->get_yclosing_products_data($year);
      }
    }
  else
    {
    $data['product'] = $this->pm->get_closing_products_data();
    }
    //var_dump($data['products']); exit();
  $this->load->view('products/closing_report',$data);
}

public function opening_stock_import()
    {
    if(isset($_FILES["file"]["name"]))
        {
        $path = $_FILES["file"]["tmp_name"];
        $object = PHPExcel_IOFactory::load($path);
        foreach($object->getWorksheetIterator() as $worksheet)
            {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            // var_dump($highestRow, $highestColumn);die;
            
            for($row=2; $row<=$highestRow; $row++)
                {
                $pCode = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $quantity = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $location = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                
                // var_dump($pCode, $quantity, $location);exit();
               
                $query = $this->db->select('pid, pCode')->from('products')->where('pCode', $pCode)->get()->row();
                
                if($query){
                    $pid = $query->pid;
                }else{
                    $pid = 0;
                }
                    
                // var_dump($pid, $quantity);exit();
                $pproduct = array(
                  'compid'     => $location,
                  'pid'      => $pid,
                  'quantity' => $quantity,
                  'regby'    => $_SESSION['uid']
                          );
                    // var_dump($purchase_product);die;       
                    $this->db->insert('store_product',$pproduct); 
                
                    $swhere = array(
                      'compid' => $location,
                      'pid' => $pid
                              );
                
                    $stpd = $this->pm->get_data('stock',$swhere);
                    // var_dump($stpd);
                
                    $this->pm->delete_data('stock',$swhere);
                
                    if($stpd)
                      {
                      $tqnt = $quantity + $stpd[0]['tquantity'];
                      }
                    else
                      {
                      $tqnt = $quantity;
                      }
                
                    $stock = array(
                      'compid'    => $location,
                      'pid'       => $pid,
                      'tquantity' => $tqnt,
                      'regby'     => $_SESSION['uid']
                              );
                    //   var_dump($stock);  
                    $this->db->insert('stock',$stock);
                }
            }
            
        
        // if($result)
        //     {
        //     $sdata = [
        //       'exception' =>'<div class="alert alert-success alert-dismissible">
        //         <h4><i class="icon fa fa-check"></i> Product import Successfully !</h4>
        //         </div>'
        //             ];  
        //     }
        // else
        //     {
        //     $sdata = [
        //       'exception' =>'<div class="alert alert-danger alert-dismissible">
        //         <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        //         </div>'
        //             ];
        //     }
        // $this->session->set_userdata($sdata);
    }   
}

public function get_product_details_report()
  {
  $data['title'] = 'Product Reports'; 
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    
    }
  else
    {
    $data['product'] = $this->pm->get_product_stock_details_data();
    }
    //var_dump($data['products']); exit();
  $this->load->view('products/product_details_report',$data);
}





}