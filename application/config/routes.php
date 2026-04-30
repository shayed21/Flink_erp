<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['forgetPassword'] = 'Login/forget_password';
$route['otpPassword'] = 'Login/otp_password';
$route['passwordSetup'] = 'Login/password_setup';

$route['Dashboard'] = 'Home';
$route['myProfile'] = 'Home/profile';
$route['comProfile'] = 'Home/company_profile';
$route['aSetting'] = 'Home/account_setting';
$route['Setting'] = 'Home/setting_pages';
$route['uSetting'] = 'Home/user_setting_pages';
$route['uReport'] = 'Home/user_reports_pages';

$route['Category'] = 'Category';
$route['subCategory'] = 'Category/sub_category_list';
$route['Unit'] = 'Category/product_units';
$route['company'] = 'Category/company_setup';
$route['warehouse'] = 'Category/warehouse_setup';
$route['vendor'] = 'Category/vendor_setup';

$route['BookSize'] = 'Category/book_size';

$route['uRole'] = 'User/user_role';
$route['User'] = 'User/user_list';

$route['Department'] = 'Employee/emp_department';
$route['Designation'] = 'Employee/emp_designation';
$route['Employee'] = 'Employee/employee_info';
$route['employeeCV'] = 'Employee/view_cv';
$route['empTarget'] = 'Employee/employee_target';
$route['empTSale'] = 'Employee/employee_target_sale_reports';
$route['empReport'] = 'Employee/employee_report';
$route['empLedger'] = 'Employee/employee_ledger';

$route['Product'] = 'Product';
$route['addProduct'] = 'Product/add_product_page';
$route['rProduct'] = 'Product/row_product_list/raw';
$route['fProduct'] = 'Product/finish_product_list/finish';
$route['viewProduct/(:num)'] = 'Product/view_product/$1';
$route['editProduct/(:num)'] = 'Product/edit_products/$1';
$route['stockReport'] = 'Product/product_reports';
$route['stockDetailsReport'] = 'Product/product_details_report';
$route['damageStock'] = 'Product/damage_product_report';
$route['pBarcode/(:num)'] = 'Product/create_product_barcode/$1';
$route['pQrcode/(:num)'] = 'Product/create_product_qrcode/$1';
$route['closeInventory'] = 'Product/closing_inventory_report';
$route['lowStock'] = 'Product/low_product_stock_reports';
$route['pdReports'] = 'Product/get_product_details_report';

$route['Quotation'] = 'Quotation';
$route['newQuotation'] = 'Quotation/new_quotation';
$route['viewQuotation/(:num)'] = 'Quotation/view_quotation/$1';
$route['editQuotation/(:num)'] = 'Quotation/edit_quotation/$1';
$route['costingReport'] = 'Quotation/costing_reports';

$route['Requisition'] = 'Quotation/purchase_quotation';
$route['newPQuotation'] = 'Quotation/new_purchase_quotation';
$route['viewPQuotation/(:num)'] = 'Quotation/view_purchase_quotation/$1';
$route['editPQuotation/(:num)'] = 'Quotation/edit_purchase_quotation/$1';
$route['approveReq/(:num)'] = 'Quotation/approve_req/$1';
$route['fRequisition'] = 'Quotation/requisition_list';
$route['newfRequisition'] = 'Quotation/new_requisition';
$route['viewfRequisition/(:num)'] = 'Quotation/view_requisition/$1';
$route['editfRequisition/(:num)'] = 'Quotation/edit_requisition/$1';

$route['delivery'] = 'Quotation/delivery_list';
$route['newDelivery'] = 'Quotation/new_delivery';
$route['searchDelivery'] = 'Quotation/search_delivery';
$route['viewDelivery/(:num)'] = 'Quotation/view_delivery/$1';

$route['finish_delivery'] = 'Quotation/fdelivery_list';
$route['newFinishDelivery'] = 'Quotation/new_fdelivery';
$route['searchFinishDelivery'] = 'Quotation/search_fdelivery';
$route['viewFinishDelivery/(:num)'] = 'Quotation/view_fdelivery/$1';

$route['SQuotation'] = 'Quotation/sale_quotation_list';
$route['newSQuotation'] = 'Quotation/new_sale_quotation';
$route['viewSQuotation/(:num)'] = 'Quotation/view_sale_quotation/$1';
$route['editSQuotation/(:num)'] = 'Quotation/edit_sale_quotation/$1';

$route['Purchase'] = 'Purchase';
$route['newPurchase'] = 'Purchase/new_purchase';
$route['viewPurchase/(:num)'] = 'Purchase/view_purchase/$1';
$route['editPurchase/(:num)'] = 'Purchase/edit_purchase/$1';
$route['approvePurchase/(:num)'] = 'Purchase/purchase_approve/$1';
$route['puQuotation/(:num)'] = 'Purchase/purchases_quotation/$1';
$route['purchaseReport'] = 'Purchase/purchases_reports';
$route['purchaseTV'] = 'Purchase/purchases_taxvat_report';

$route['Sale'] = 'Sale';
$route['newSale'] = 'Sale/new_sale';
$route['viewSale/(:num)'] = 'Sale/view_invoice/$1';
$route['editSale/(:num)'] = 'Sale/edit_sale/$1';
$route['approveSale/(:num)'] = 'Sale/sale_approve/$1';
$route['saleQuotation/(:num)'] = 'Sale/sale_quotation/$1';
$route['saleReport'] = 'Sale/all_sales_reports';
$route['saleProduct'] = 'Sale/sales_product_reports';
$route['salesTV'] = 'Sale/sales_taxvat_report';
$route['childSReport'] = 'Sale/child_sales_reports';
$route['tsProduct'] = 'Sale/top_sale_product_report';
$route['msProduct'] = 'Sale/monthly_sale_product_report';

$route['Return'] = 'Returns';
$route['newReturn'] = 'Returns/new_return';
$route['viewReturn/(:num)'] = 'Returns/view_return/$1';
$route['editReturn/(:num)'] = 'Returns/edit_returns/$1';
$route['pReturn'] = 'Returns/purchase_return_list';
$route['newpReturn'] = 'Returns/new_purchase_return';
$route['viewpReturn/(:num)'] = 'Returns/view_purchase_return/$1';
$route['editpReturn/(:num)'] = 'Returns/edit_purchase_return/$1';

$route['Manufacturer'] = 'Manufacturer';
$route['newManufacturer'] = 'Manufacturer/new_manufacturer';
$route['viewManufacturer/(:num)'] = 'Manufacturer/view_manufacturer/$1';
$route['editManufacturer/(:num)'] = 'Manufacturer/edit_manufacturer/$1';
$route['approveManufacturer/(:num)'] = 'Manufacturer/approve_manufacturer/$1';
$route['manufacturerReport'] = 'Manufacturer/manufacturer_reports';

$route['VManufacturer'] = 'Vendor_m/index';
$route['newVManufacturer'] = 'Vendor_m/new_manufacturer';
$route['viewVManufacturer/(:num)'] = 'Vendor_m/view_manufacturer/$1';
$route['editVManufacturer/(:num)'] = 'Vendor_m/edit_manufacturer/$1';
$route['approveVManufacturer/(:num)'] = 'Vendor_m/approve_manufacturer/$1';
$route['vmanufacturerReport'] = 'Vendor_m/manufacturer_reports';

$route['OManufacturer'] = 'O_manufacturer/index';
$route['newOManufacturer'] = 'O_manufacturer/new_manufacturer';
$route['viewOManufacturer/(:num)'] = 'O_manufacturer/view_manufacturer/$1';
$route['editOManufacturer/(:num)'] = 'O_manufacturer/edit_manufacturer/$1';
$route['approveOManufacturer/(:num)'] = 'O_manufacturer/approve_manufacturer/$1';
$route['omanufacturerReport'] = 'O_manufacturer/manufacturer_reports';

$route['RManufacturer'] = 'R_manufacturer/index';
$route['newRManufacturer'] = 'R_manufacturer/new_manufacturer';
$route['viewRManufacturer/(:num)'] = 'R_manufacturer/view_manufacturer/$1';
$route['editRManufacturer/(:num)'] = 'R_manufacturer/edit_manufacturer/$1';




$route['service'] = 'Service/index';

// Warranty Management
$route['warrantyList'] = 'Warranty/index';
$route['checkWarranty'] = 'Warranty/check_warranty';
$route['newWarranty'] = 'Warranty/new_claim';
$route['viewWarranty/(:num)'] = 'Warranty/view_claim/$1';

// Service Orders
$route['serviceList'] = 'Serviceorder/index';
$route['newServiceOrder'] = 'Serviceorder/new_service';
$route['viewService/(:num)'] = 'Serviceorder/view_service/$1';

$route['leaveDays'] = 'Hradmin/leave_days_setup';
$route['lApply'] = 'Hradmin/user_leave_application';
$route['viewLeave/(:num)'] = 'Hradmin/view_user_leave/$1';
$route['lApplylist'] = 'Hradmin/leave_application_list';
$route['fBonus'] = 'Hradmin/festival_bonus_setup';
$route['pBonus'] = 'Hradmin/performance_bonus_setup';
$route['workDays'] = 'Hradmin/working_day_setup';
$route['offTime'] = 'Hradmin/office_time_setup';
$route['sStructure'] = 'Hradmin/salary_structure_setup';

// Payroll central dashboard
$route['payroll'] = 'Payroll';

$route['empAttend'] = 'Hradmin/employee_attendance';
$route['newempAttend'] = 'Hradmin/new_employee_attendance';
$route['empAReport'] = 'Hradmin/emp_attendance_report';

$route['empAttendMachine'] = 'Hradmin/employee_attendance_machine';

// Receipt Voucher
$route['rVoucher'] = 'Voucher/received_voucher_list';
$route['newRVoucher'] = 'Voucher/new_received_voucher';
$route['viewRVoucher/(:num)'] = 'Voucher/received_voucher_details/$1';
$route['editRVoucher/(:num)'] = 'Voucher/received_voucher_edit/$1';

// Payment Voucher
$route['pVoucher'] = 'Voucher/payment_voucher_list';
$route['newPVoucher'] = 'Voucher/new_payment_voucher';
$route['viewPVoucher/(:num)'] = 'Voucher/payment_voucher_details/$1';
$route['editPVoucher/(:num)'] = 'Voucher/payment_voucher_edit/$1';

// Contra Voucher
$route['cVoucher'] = 'Voucher/contra_voucher_list';
$route['newCVoucher'] = 'Voucher/new_contra_voucher';
$route['viewCVoucher/(:num)'] = 'Voucher/contra_voucher_details/$1';
$route['editCVoucher/(:num)'] = 'Voucher/contra_voucher_edit/$1';

//Journal Entry
$route['jVoucher'] = 'Voucher/journal_voucher_list';
$route['newJVoucher'] = 'Voucher/new_journal_voucher';
$route['viewJVoucher/(:num)'] = 'Voucher/journal_voucher_details/$1';
$route['editJVoucher/(:num)'] = 'Voucher/journal_voucher_edit/$1';
$route['jvReports'] = 'Voucher/journal_voucher_reports';

$route['mAType'] = 'Chartofaccounting/major_account_type_list';
$route['sAType'] = 'Chartofaccounting/sub_account_type_list';
$route['cAType'] = 'Chartofaccounting/child_account_type_list';
$route['newCAccount'] = 'Chartofaccounting/new_child_account_type';
$route['editCAccount/(:num)'] = 'Chartofaccounting/edit_child_account/$1';
$route['coaReport'] = 'Chartofaccounting/chart_of_account_report';
$route['journalEntry'] = 'Chartofaccounting/journal_entry_account_list';
$route['balanceSheet'] = 'Chartofaccounting/balance_sheet_list';
$route['incomeStatement'] = 'Chartofaccounting/income_statement_list';
$route['trailBalance'] = 'Chartofaccounting/trail_balance_list';
$route['generalLedger'] = 'Chartofaccounting/general_ledger_list';
$route['general2Ledger'] = 'Chartofaccounting/general_2ledger_list';
$route['voucherLedger'] = 'Chartofaccounting/voucher_ledger_report';
$route['StraightReport'] = 'Chartofaccounting/straight_ledger_report';
$route['ReducingReport'] = 'Chartofaccounting/reducing_ledger_report';
$route['fassetReport'] = 'Chartofaccounting/fixed_assets_report';
$route['eSMentReport'] = 'Chartofaccounting/equity_statement_report';


$route['user_with_device'] = 'welcome/user_id_with_device';
$route['deviceEmployee'] = 'welcome/user_info';

$route['empPayment']  = 'Employee_payment/index';
$route['nempPayment']  = 'Employee_payment/new_emp_payment';
$route['editEPayment/(:num)']  = 'Employee_payment/edit_emp_payment/$1';
$route['emppDetails/(:num)'] = 'Employee_payment/emp_payment_details/$1'; 
$route['emppReport']  = 'Employee_payment/emp_payment_report';

// $route['posSales']  = 'Pos';
// $route['printPSale/(:num)'] = 'Pos/pos_sales_details/$1';
$route['posSales']  = 'Sale/pos_sales_info';
$route['printPSale/(:num)'] = 'Sale/pos_sales_details/$1'; 

$route['userAccess'] = 'Access_setup/user_access_setup';
$route['viewUAccess/(:num)'] = 'Access_setup/view_uaccess_setup/$1';
$route['editUAccess/(:num)'] = 'Access_setup/edit_uaccess_setup/$1';

$route['notice'] = 'Hradmin/user_notice';
$route['uNotice'] = 'Hradmin/user_notice_lists';
$route['empAttend'] = 'Hradmin/employee_attendance';
$route['lPayment'] = 'Hradmin/leave_payment_list';
$route['otPayment'] = 'Hradmin/overtime_payment_list';

$route['cusReport'] = 'Customer/all_customer_reports';
$route['cusLedger'] = 'Customer/customer_ledger_report';

$route['supplierReport'] = 'Supplier/supplier_report';
$route['supplierLedger'] = 'Supplier/supplier_ledger';


$route['Workschedule'] = 'Workschedule/work_schedule_list';
$route['newWSchedule'] = 'Workschedule/new_work_schedule';
$route['viewWSchedule/(:num)'] = 'Workschedule/view_work_schedule/$1';
$route['editWSchedule/(:num)'] = 'Workschedule/edit_work_schedule/$1';

// Sales Quotation Migration (run once to create tables)
$route['migrateQuotation'] = 'MigrateQuotation/run';

// Sales Quotation Routes
$route['SalesQuotation'] = 'SalesQuotation';
$route['newSalesQuotation'] = 'SalesQuotation/new_quotation';
$route['viewSalesQuotation/(:num)'] = 'SalesQuotation/view_quotation/$1';
$route['editSalesQuotation/(:num)'] = 'SalesQuotation/edit_quotation/$1';
$route['deleteSalesQuotation/(:num)'] = 'SalesQuotation/delete_quotation/$1';
$route['convertQuotation/(:num)'] = 'SalesQuotation/convert_to_sale/$1';
$route['quotationStatus/(:num)/(:any)'] = 'SalesQuotation/update_status/$1/$2';
$route['duplicateSalesQuotation/(:num)'] = 'SalesQuotation/duplicate_quotation/$1';

