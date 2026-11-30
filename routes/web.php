<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\UserController;
use App\Http\Controllers\warehouseController;
use App\Http\Controllers\rolesController;
use App\Http\Controllers\settingsController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\productController;
use App\Http\Controllers\brandController;
use App\Http\Controllers\filesController;
use App\Http\Controllers\discountsController;
use App\Http\Controllers\stockController;
use App\Http\Controllers\taxController;
use App\Http\Controllers\supplierController;
use App\Http\Controllers\posController;
use App\Http\Controllers\posSettingsController;
use App\Http\Controllers\themeController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\posCustomersController;
use App\Http\Controllers\customFieldsController;
use App\Http\Controllers\countryController;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\blogController;
use App\Http\Controllers\salesController;
use App\Http\Controllers\payrollController;
use App\Http\Controllers\attendanceController;
use App\Http\Controllers\reportsController;
use App\Http\Controllers\accountsController;
use App\Http\Controllers\mechanicController;
use App\Http\Controllers\sitemapController;
use App\Http\Controllers\mailController;
use App\Http\Controllers\pageController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\workshopController;
use App\Http\Controllers\viewsController;

use App\Http\Controllers\cashPurchaseController;
use App\Http\Controllers\partExController;

use App\Http\Controllers\Files;

use App\Http\Controllers\PayPalController;

use App\Models\Warehouse;
use App\Models\PosOrders;
/* ------------------------------------

//Frontend Theme for System

-------------------------------------- */

Route::get('/', [themeController::class, 'index'])->name('homepage');
Route::get('/customer/login', [themeController::class, 'loginPage'])->name('front.login')->middleware('lscache:max-age=30000;public');
Route::get('/customer/register', [themeController::class, 'registerPage'])->name('front.register');
Route::get('/customer/register/get-state-id', [themeController::class, 'getStateId'])->name('get.state.id');
Route::get('/customer/my-account', [themeController::class, 'profilePage'])->name('front.profile');
Route::get('/about-us', [themeController::class, 'aboutusPage'])->name('front.aboutus');
Route::get('/contact-us', [themeController::class, 'contactusPage'])->name('front.contact');
Route::post('/contact-us', [mailController::class, 'sendMail'])->name('send.mail');
Route::get('/shop', [themeController::class, 'shopPage'])->name('front.shop');
Route::get('/blog', [themeController::class, 'blogPage'])->name('front.blog');
Route::get('/blog/{post_slug}', [themeController::class, 'postPage'])->name('front.post');
Route::get('/page/{page_slug}', [themeController::class, 'pagePage'])->name('front.page');
Route::get('/services', [themeController::class, 'servicePage'])->name('front.services');
Route::get('/services/{slug}', [themeController::class, 'serviceDetailsPage'])->name('front.service');
Route::get('/book-a-service', [themeController::class, 'bookService'])->name('front.book.service');

Route::get('/shop/{brand_slug}/{product_slug}', [themeController::class, 'productPage'])->name('front.product');
Route::post('/customer/register', [customerController::class, 'register']);
Route::post('/customer/login', [customerController::class, 'login']);
Route::get('/customer/logout', [customerController::class, 'logout'])->name('front.logout');


Route::get('/category/{category_slug}', [themeController::class, 'category'])->name('front.category');
Route::get('/brand/{brand_slug}', [themeController::class, 'brand'])->name('front.brand');
Route::get('/search', [themeController::class, 'search'])->name('front.search');

Route::get('/cart', [themeController::class, 'cartPage'])->name('front.cart');
Route::get('/checkout', [themeController::class, 'checkoutPage'])->name('front.checkout');
Route::post('/checkout', [themeController::class, 'checkout']);
Route::post('/checkout/pay', [themeController::class, 'checkoutPay'])->name('front.checkout.pay');

Route::get('/addtocart/{id}', [themeController::class, 'addToCart'])->name('front.add.cart');
Route::get('/singletocart/{id}/{quantity}', [themeController::class, 'singleToCart'])->name('front.single.add.cart');
Route::get('/removefromcart/{id}', [themeController::class, 'removeFromCart'])->name('front.remove.cart');

Route::get('/getstates/{id}', [countryController::class, 'getStates']);






/* ------------------------------------

Admin Panel Details for Southwark System

-------------------------------------- */

Route::get('view', [viewsController::class, 'view'])->name('view');

Route::get("admin/checkProducts", [warehouseController::class, 'checkProducts'])->name('');



//Admin Panel Login
Route::get("admin/login", [UserController::class, 'showLogin'])->name('admin.login');
Route::get("admin/logout", [UserController::class, 'logout'])->name('admin.logout');
Route::post("admin/login", [UserController::class, 'adminLogin']);


//Warehouse
Route::get("admin/warehouse", [warehouseController::class, 'warehousePage'])->name('view.warehouse');
Route::get("admin/warehouse/add", [warehouseController::class, 'addWarehousePage'])->name('add.warehouse');
Route::get("admin/warehouse/edit/{id}", [warehouseController::class, 'editWarehousePage'])->name('edit.warehouse');
Route::get("admin/warehouse/delete/{id}", [warehouseController::class, 'deleteWarehouse'])->name('delete.warehouse');
Route::post("admin/warehouse/add", [warehouseController::class, 'addWarehouse']);
Route::post("admin/warehouse/edit", [warehouseController::class, 'editWarehouse'])->name('save.edit.warehouse');
Route::get("admin/warehouse/timings", [warehouseController::class, 'warehouseTimingsPage'])->name('warehouse.timings');
Route::post("admin/warehouse/timings", [warehouseController::class, 'warehouseTimings']);
Route::get("admin/warehouse/timings/{id}", [warehouseController::class, 'getWarehouseTimings']);

//Roles
Route::get("admin/roles", [rolesController::class, 'rolePage'])->name('view.role');
Route::get("admin/role/add", [rolesController::class, 'addRolePage'])->name('add.role');
Route::get("admin/role/edit/{id}", [rolesController::class, 'editRolePage'])->name('edit.role');
Route::get("admin/role/delete/{id}", [rolesController::class, 'deleteRole'])->name('delete.role');
Route::post("admin/role/add", [rolesController::class, 'addRole']);
Route::post("admin/role/edit", [rolesController::class, 'editRole'])->name('save.edit.role');


//Admin Panel

Route::get("admin/", [UserController::class, 'showDashboard'])->name('admin.panel');
Route::get("admin/dashboard", [UserController::class, 'showDashboard'])->name('admin.dashboard');
Route::get("admin/settings", [settingsController::class, 'show'])->name('admin.settings');
Route::post("admin/settings/save", [settingsController::class, 'updateDetails']);
Route::get("admin/settings/slider", [settingsController::class, 'sliderPage'])->name('admin.settings.slider');
Route::get("admin/settings/slider/add", [settingsController::class, 'sliderAddPage'])->name('admin.settings.slider.add');
Route::post("admin/settings/slider/add", [settingsController::class, 'sliderAddPage']);
Route::get("admin/settings/slider/edit/{id}", [settingsController::class, 'sliderEdit'])->name('admin.settings.slider.edit');
Route::post("admin/settings/slider/edit/{id}", [settingsController::class, 'sliderEdit']);
Route::get("admin/settings/slider/delete/{id}", [settingsController::class, 'sliderDelete'])->name('admin.settings.slider.delete');
Route::get("admin/cache", [settingsController::class, 'cachePage'])->name('admin.cache');
Route::post("admin/cache", [settingsController::class, 'cachePage']);

Route::get("admin/artisan", [settingsController::class, 'artisanPage'])->name('admin.artisan');
Route::post("admin/artisan", [settingsController::class, 'artisanPage']);

//POS Settings
Route::get("admin/pos-settings", [posSettingsController::class, 'posSettings'])->name('admin.pos.settings');
Route::post("admin/pos-settings", [posSettingsController::class, 'posSettings']);
Route::get("admin/pos-settings/general-products", [posSettingsController::class, 'posGeneralProducts'])->name('admin.pos.general.products');
Route::post("admin/pos-settings/general-products", [posSettingsController::class, 'posGeneralProducts']);


//Users
Route::get("admin/user", [UserController::class, 'userPage'])->name('view.user');
Route::get("admin/user/add", [UserController::class, 'addUserPage'])->name('add.user');
Route::get("admin/user/edit/{id}", [UserController::class, 'editUserPage'])->name('edit.user');
Route::get("admin/user/view/{id}", [UserController::class, 'viewUserProfile'])->name('view.user.profile');
Route::get("admin/user/delete/{id}", [UserController::class, 'deleteUser'])->name('delete.user');
Route::post("admin/user/add", [UserController::class, 'addUser']);
Route::post("admin/user/edit", [UserController::class, 'editUser'])->name('save.edit.user');
Route::get("admin/user/multi-warehouse-users", [UserController::class, 'multiWarehouseUsers'])->name('multi.warehouse.users');
Route::post("admin/user/multi-warehouse-users", [UserController::class, 'multiWarehouseUsers']);


//Profile
Route::get("admin/profile", [UserController::class, 'showProfile'])->name('admin.profile');
Route::get("admin/profile/edit", [UserController::class, 'showEditProfile'])->name('admin.profile.edit');
Route::post("admin/profile/save", [UserController::class, 'saveProfile']);

//Users
Route::get("admin/customer", [customerController::class, 'customerPage'])->name('view.customer');
Route::post("admin/customer", [customerController::class, 'customerPage']);
Route::get("admin/customer/add", [customerController::class, 'addCustomer'])->name('add.customer');
Route::get("admin/customer/add-instant-customer", [customerController::class, 'addInstantCustomer'])->name('add.instant.customer');
Route::post("admin/customer/add", [customerController::class, 'addCustomer']);
Route::get("admin/customer/edit/{id}", [customerController::class, 'editcustomerPage'])->name('edit.customer');
Route::get("admin/customer/view/{id}", [customerController::class, 'viewcustomerProfile'])->name('view.customer.profile');
Route::get("admin/customer/delete/{id}", [customerController::class, 'deletecustomer'])->name('delete.customer');
Route::post("admin/customer/add", [customerController::class, 'addcustomer']);
Route::post("admin/customer/edit", [customerController::class, 'editcustomer'])->name('save.edit.customer');


//POS Customers
Route::get("pos/pos-customer", [posCustomersController::class, 'customerPage'])->name('view.pos.customer');
Route::post("pos/pos-customer", [posCustomersController::class, 'customerPage']);
Route::get("pos/pos-customer/registration-form", [posCustomersController::class, 'posCustomerRegistrationForm'])->name('add.pos.customer');
Route::post("pos/pos-customer/registration-form", [posCustomersController::class, 'posCustomerRegistrationForm']);
Route::post("pos/pos-customer/add-instant-customer", [posCustomersController::class, 'addInstantCustomer'])->name('add.instant.pos.customer');
Route::post("pos/pos-customer/add", [posCustomersController::class, 'addCustomer']);
Route::get("pos/pos-customer/edit/{id}", [posCustomersController::class, 'editcustomerPage'])->name('edit.pos.customer');
Route::get("pos/pos-customer/view/{id}", [posCustomersController::class, 'viewcustomerProfile'])->name('view.pos.customer.profile');
Route::get("pos/pos-customer/delete/{id}", [posCustomersController::class, 'deletecustomer'])->name('delete.pos.customer');
Route::post("pos/pos-customer/add", [posCustomersController::class, 'addcustomer']);
Route::post("pos/pos-customer/edit", [posCustomersController::class, 'editcustomer'])->name('save.edit.pos.customer');
Route::get("pos/pos-customer/custom-fields", [customFieldsController::class, 'customFieldsPage'])->name('custom.fields.page');
Route::post("pos/pos-customer/custom-fields/add", [customFieldsController::class, 'addCustomField'])->name('add.custom.field');

Route::get("pos/pos-customer/add-cash-purchase", [posCustomersController::class, 'posCashPurchaseForm'])->name('add.cash.purchase');
Route::post("pos/pos-customer/add-cash-purchase", [posCustomersController::class, 'posCashPurchaseForm']);
Route::get("pos/pos-customer/get-details-from-phone", [posCustomersController::class, 'getCustomerDetailsFromPhone'])->name('pos.customer.details.phone');

Route::get("pos/pos-customer/add-part-ex", [posCustomersController::class, 'posPartExForm'])->name('add.part.ex');
Route::post("pos/pos-customer/add-part-ex", [posCustomersController::class, 'posPartExForm']);

Route::get("pos/pos-customer/interface", [posCustomersController::class, 'customerInterface'])->name('customer.interface');
Route::get("pos/pos-customer/interface2", [posCustomersController::class, 'customerInterface2'])->name('customer.interface2');
Route::get("pos/pos-customer/interface-links", [posCustomersController::class, 'customerInterfaceLinks'])->name('customer.interface.links');
Route::get("pos/pos-customer/load-customer-form", [posCustomersController::class, 'loadCustomerForm'])->name('load.customer.form');
Route::post("pos/pos-customer/submit-load-form", [posCustomersController::class, 'submitLoadCustomerForm'])->name('submit.load.customer.form');

Route::get("admin/pos-settings/cash-purchase-questions", [customFieldsController::class, 'addCashPurchaseQuestions'])->name('add.cash.purchase.questions');
Route::post("admin/pos-settings/cash-purchase-questions", [customFieldsController::class, 'addCashPurchaseQuestions']);

Route::get("admin/cash-purchases", [cashPurchaseController::class, 'viewCashPurchases'])->name('view.cash.purchases');
Route::post("admin/cash-purchases", [cashPurchaseController::class, 'viewCashPurchases']);

Route::get("admin/view-cash-purchase", [cashPurchaseController::class, 'viewSingleCashPurchase'])->name('view.single.cash.purchase');

Route::get("admin/import-cash-purchases", [cashPurchaseController::class, 'ImportCashPurchases'])->name('import.cash.purchases');
Route::post("admin/import-cash-purchases", [cashPurchaseController::class, 'ImportCashPurchases']);

Route::get("admin/part-ex", [partExController::class, 'viewPartEx'])->name('view.part.ex');
Route::post("admin/part-ex", [partExController::class, 'viewPartEx']);
Route::get("admin/view-single-part-ex", [partExController::class, 'viewSinglePartEx'])->name('view.single.part.ex');


//POS Customer Center
Route::get("customer-center/send-email", [posCustomersController::class, 'sendEmail'])->name('customer.send.email');
Route::post("customer-center/send-email", [posCustomersController::class, 'sendEmail']);
Route::get("customer-center/get-email-template", [mailController::class, 'getEmailTemplate'])->name('get.email.template');

//Suppliers
Route::get("admin/supplier", [supplierController::class, 'supplierPage'])->name('view.supplier');
Route::get("admin/supplier/add", [supplierController::class, 'addSupplierPage'])->name('add.supplier');
Route::get("admin/supplier/edit/{id}", [supplierController::class, 'editSupplierPage'])->name('edit.supplier');
Route::get("admin/supplier/view/{id}", [supplierController::class, 'viewSupplierProfile'])->name('view.supplier.profile');
Route::get("admin/supplier/delete/{id}", [supplierController::class, 'deleteSupplier'])->name('delete.supplier');
Route::post("admin/supplier/add", [supplierController::class, 'addSupplier']);
Route::post("admin/supplier/edit", [supplierController::class, 'editSupplier'])->name('save.edit.supplier');

//Categories
Route::get("admin/category", [categoryController::class, 'categoryPage'])->name('view.category');
Route::get("admin/category/add", [categoryController::class, 'addCategoryPage'])->name('add.category.page');
Route::get("admin/category/edit/{id}", [categoryController::class, 'editCategoryPage'])->name('edit.category');
Route::get("admin/category/delete/{id}", [categoryController::class, 'deleteCategory'])->name('delete.category');
Route::post("admin/category/add", [categoryController::class, 'addCategory'])->name('add.category');
Route::get("admin/category/addInstant", [categoryController::class, 'addInstantCategory'])->name('add.instant.category');
Route::post("admin/category/edit", [categoryController::class, 'editCategory'])->name('save.edit.category');

Route::get("admin/brand", [brandController::class, 'brandPage'])->name('view.brand');
Route::get("admin/brand/add", [brandController::class, 'addBrandPage'])->name('add.brand.page');
Route::get("admin/brand/edit/{id}", [brandController::class, 'editBrandPage'])->name('edit.brand');
Route::get("admin/brand/delete/{id}", [brandController::class, 'deleteBrand'])->name('delete.brand');
Route::post("admin/brand/add", [brandController::class, 'addBrand'])->name('add.brand');
Route::get("admin/brand/addInstant", [brandController::class, 'addInstantBrand'])->name('add.instant.brand');
Route::post("admin/brand/edit", [brandController::class, 'editBrand'])->name('save.edit.brand');

//Products
//Products Search Pages
Route::get("admin/product", [productController::class, 'allProductPage'])->name('view.product');
Route::get("admin/product/category/{id}", [productController::class, 'catProductPage'])->name('cat.view.product');
Route::get("admin/product/brand/{id}", [productController::class, 'brandProductPage'])->name('brand.view.product');
Route::get("admin/product/search/", [productController::class, 'searchProductPage'])->name('search.view.product');
Route::get("admin/product/check-pos-code", [productController::class, 'checkPosCode'])->name('check.pos.code');
Route::get("admin/product/check-prefered-code", [productController::class, 'checkPreferedCode'])->name('check.prefered.code');


//Products Operation
Route::get("admin/product/add-instant-product", [productController::class, 'addInstantProduct'])->name('add.instant.product');
Route::post("admin/product/add-instant-product", [productController::class, 'addInstantProduct']);

//Sync Products for both databases
Route::get("admin/product/sync", [productController::class, 'syncProducts'])->name('sync.products');


Route::get("admin/product/excel/add", [productController::class, 'addExcelProductPage'])->name('add.excel.product');
Route::post("admin/product/excel/add", [productController::class, 'addExcelProductPage']);
Route::post("admin/product/variation/excel/add", [productController::class, 'addExcelVariation'])->name('add.excel.variation');
Route::get("admin/product/barcode-scan", [productController::class, 'barcodeScan'])->name('scan.barcode');
Route::get("admin/product/edit/{id}", [productController::class, 'editProductPage'])->name('edit.product');
Route::get("admin/product/delete/{id}", [productController::class, 'deleteProduct'])->name('delete.product');
Route::post("admin/product/add", [productController::class, 'addProduct']);
Route::post("admin/product/edit", [productController::class, 'editProduct'])->name('save.edit.product');
Route::get("admin/product/createSlug", [productController::class, 'createSlug']);
Route::get("admin/category/createSlug", [categoryController::class, 'createSlug'])->name('createCatSlug');
Route::get("admin/brand/createSlug", [brandController::class, 'createSlug'])->name('createBrandSlug');
Route::get("admin/product/varaiation/delete", [productController::class, 'deleteProductVariation'])->name('delete.product.variation');
Route::get("/get-product-variation", [productController::class, 'getProductVariation'])->name('get.product.variation');
Route::get("admin/product/addInstantType", [productController::class, 'addInsantProductType'])->name('add.instant.type');
Route::get("admin/products/search-new-bikes-list", [productController::class, 'get_warehouse_new_bikes_list']);
Route::get("admin/products/search-warehouse-products", [productController::class, 'get_search_warehouse_product'])->name('search.warehouse.products');
Route::get("admin/products/search-all-products", [productController::class, 'get_search_all_product'])->name('search.all.products');

//Service Operation
Route::get("admin/services", [serviceController::class, 'allServicePage'])->name('view.service');
Route::post("admin/services", [serviceController::class, 'allServices']);
Route::get("admin/service/add", [serviceController::class, 'addServicePage'])->name('add.service');
Route::get("admin/service/edit/{id}", [serviceController::class, 'editServicePage'])->name('edit.service');
Route::get("admin/service/delete/{id}", [serviceController::class, 'deleteService'])->name('delete.service');
Route::post("admin/service/add", [serviceController::class, 'addService']);
Route::post("admin/service/edit", [serviceController::class, 'editService'])->name('save.edit.service');
Route::get("admin/service/createSlug", [serviceController::class, 'createSlug'])->name('createServiceSlug');

//Blog Operation
Route::get("admin/posts", [blogController::class, 'allPostPage'])->name('view.post');
Route::post("admin/posts", [blogController::class, 'allPosts']);
Route::get("admin/post/add", [blogController::class, 'addPostPage'])->name('add.post');
Route::get("admin/post/edit/{id}", [blogController::class, 'editPostPage'])->name('edit.post');
Route::get("admin/post/delete/{id}", [blogController::class, 'deletePost'])->name('delete.post');
Route::post("admin/post/add", [blogController::class, 'addPost']);
Route::post("admin/post/edit", [blogController::class, 'editPost'])->name('save.edit.post');
Route::get("admin/admin/post/createSlug", [blogController::class, 'createSlug'])->name('blogSlug');

//Pages Operation
Route::get("admin/pages", [pageController::class, 'allPagePage'])->name('view.page');
Route::post("admin/pages", [pageController::class, 'allPages']);
Route::get("admin/page/add", [pageController::class, 'addPagePage'])->name('add.page');
Route::get("admin/page/edit/{id}", [pageController::class, 'editPagePage'])->name('edit.page');
Route::get("admin/page/delete/{id}", [pageController::class, 'deletePage'])->name('delete.page');
Route::post("admin/page/add", [pageController::class, 'addPage']);
Route::post("admin/page/edit", [pageController::class, 'editPage'])->name('save.edit.page');
Route::get("admin/admin/page/createSlug", [pageController::class, 'createSlug'])->name('pageSlug');

Route::get("admin/page/custom-page-builder", [pageController::class, 'customPageBuilder'])->name('page.custom.builder');
Route::post("admin/page/custom-page-builder", [pageController::class, 'customPageBuilder']);
Route::post("admin/page/create-custom-page", [pageController::class, 'createCustomPage'])->name('page.create.custom');

Route::get("admin/page/custom-page-builder/edit/{id}", [pageController::class, 'editcustomPageBuilder'])->name('page.edit.custom.builder');
Route::post("admin/page/custom-page-builder/edit/{id}", [pageController::class, 'editcustomPageBuilder']);


//Discounts
Route::get("admin/discounts", [discountsController::class, 'viewDiscounts'])->name('view.discounts');
Route::post("admin/discounts/add", [discountsController::class, 'addDiscounts'])->name('add.discounts');
Route::get("admin/discounts/edit/{id}", [discountsController::class, 'editDiscountsPage'])->name('edit.discounts.page');
Route::post("admin/discounts/edit", [discountsController::class, 'editDiscounts'])->name('edit.discounts');
Route::get("admin/discounts/delete/{id}", [discountsController::class, 'deleteDiscount'])->name('delete.discounts');

//Tax
Route::get("admin/tax", [taxController::class, 'viewTax'])->name('view.tax');
Route::post("admin/tax/add", [taxController::class, 'addTax'])->name('add.tax');
Route::post("admin/tax/edit", [taxController::class, 'editTax'])->name('edit.tax');
Route::get("admin/tax/delete/{id}", [taxController::class, 'deleteTax'])->name('delete.tax');

//Stocks

//Route::get("admin/stock/{id}", [stockController::class, 'viewStock'])->name('view.stock');
Route::get("admin/stock/add", [stockController::class, 'addStockPage'])->name('add.stock.page');
Route::post("admin/stock/add", [stockController::class, 'addStock'])->name('add.stock');
Route::get("admin/stock/edit/{id}", [stockController::class, 'editStockPage'])->name('edit.stock.page');
Route::post("admin/stock/edit", [stockController::class, 'editStock'])->name('edit.stock');
Route::get("admin/stock/delete/{id}/{ref_num}", [stockController::class, 'deleteStock'])->name('delete.stock');
Route::get("admin/stock/add-product", [stockController::class, 'addStockProduct'])->name('add.stock.product');
Route::get("admin/stock/view/{id}", [stockController::class, 'viewStockDetails'])->name('view.stock.details');
Route::get("admin/stock/ajax-delete-stock", [stockController::class, 'ajaxDeleteStockFromInvoice'])->name('ajax.delete.stock');

Route::get("admin/stock/amend-product-stock", [stockController::class, 'amendProductStock'])->name('amend.product.stock');
Route::post("admin/stock/amend-product-stock", [stockController::class, 'amendProductStock']);

Route::get("admin/stock/get-product-warehouse-stock-details", [stockController::class, 'getProductWarehouseStockDetails'])->name('get.product.warehouse.stock.details');
Route::post("admin/stock/amend-product-warehouse-stock-details", [stockController::class, 'amendProductWarehouseStockDetails'])->name('amend.product.warehouse.stock.details');

//Inventory Functions
Route::prefix('inventory')->middleware('check_login')->group(function () {
    Route::middleware('user_role:is_view_stock')->group(function () {
        Route::get("/stocks", [stockController::class, 'viewStockPage'])->name('view.stock.page');
        Route::get("/product-stocks", [stockController::class, 'viewProductStock'])->name('view.product.stock');
        Route::post("/product-stocks", [stockController::class, 'viewProductStock']);

        Route::get("/category-wise-total-stock", [stockController::class, 'categoryWiseTotalStock'])->name('category.wise.total.stock');
        Route::post("/category-wise-total-stock", [stockController::class, 'categoryWiseTotalStock']);
        Route::get("/category-wise-stock", [stockController::class, 'categoryWiseStock'])->name('category.wise.stock');
        Route::post("/category-wise-stock", [stockController::class, 'categoryWiseStock']);

        Route::get("/category-stock", [stockController::class, 'categoryStock'])->name('category.stock');
        Route::post("/category-stock", [stockController::class, 'categoryStock']);

    });
    Route::middleware('user_role:is_reports')->group(function () {
        Route::get("/", [InventoryController::class, 'viewInventory'])->name('view.inventory');
        Route::get("/warehouse/{id}", [InventoryController::class, 'viewWarehouseInventory'])->name('view.warehouse.inventory');
        Route::get("/by-type", [InventoryController::class, 'viewWarehouseInventoryByType'])->name('view.inventory.type');
        Route::get("/bikes", [InventoryController::class, 'viewBikesInventory'])->name('view.bikes.inventory');
        Route::get("/bikes/boxed", [InventoryController::class, 'viewBoxedBikes'])->name('view.boxed.bikes');
        Route::get("/bikes/hold", [InventoryController::class, 'viewHoldBikes'])->name('view.hold.bikes');
        Route::get("/bikes/produced", [InventoryController::class, 'viewProducedBikes'])->name('view.produced.bikes');
        Route::get("/produce-bike", [InventoryController::class, 'produceBike'])->name('produce.bike');
        Route::post("/produce-bike", [InventoryController::class, 'produceBike']);
    });
});



//POS Routes
Route::get("pos", [posController::class, 'index'])->name('pos');
// Route::get("pos2", [posController::class, 'index2'])->name('pos2');
Route::get("pos/open-register", [posController::class, 'openRegister'])->name('pos.open.register');
Route::get("pos/open-previous-register", [posController::class, 'openPreviousRegister'])->name('pos.open.previous.register');
Route::get("pos/get-customers/{w_id}", [posController::class, 'get_warehouse_customers'])->name('pos.warehouse.customers');
Route::get("pos/get-services/{w_id}", [posController::class, 'get_warehouse_services'])->name('pos.warehouse.services');
Route::get("pos/get-product", [posController::class, 'get_warehouse_product']);
Route::get("pos/get-product-from-barcode", [posController::class, 'get_warehouse_product_from_barcode']);
Route::get("pos/search-products", [posController::class, 'get_search_warehouse_product']);
Route::get("pos/get-archive-product", [posController::class, 'get_archive_product']);
Route::get("pos/get-type-product", [posController::class, 'get_type_product']);
Route::get("pos/get-featured-product", [posController::class, 'get_featured_product']);
Route::get("pos/get-services", [posController::class, 'get_services']);
Route::get("pos/get-service", [posController::class, 'get_warehouse_service']);
Route::post("pos/save", [posController::class, 'posSave'])->name('pos.save');
Route::post("pos/js-save", [posController::class, 'posJsSave'])->name('pos.js.save');
Route::post("pos/js-deposit-save", [posController::class, 'posJsDepositSave'])->name('pos.js.deposit.save');
Route::get("pos/save-job", [posController::class, 'posSaveJob'])->name('pos.save.job');
Route::post("pos/save-job", [posController::class, 'posSaveJob']);
Route::get("pos/complete-job", [posController::class, 'posCompleteJob'])->name('pos.complete.job');
Route::get("pos/cancel-job", [posController::class, 'posCancelJob'])->name('pos.cancel.job');
Route::get("pos/book-service", [posController::class, 'bookService'])->name('pos.book.service');
Route::get("pos/recent-sales", [posController::class, 'recentSales'])->name('pos.recent.sales');
Route::get("pos/recent-draft", [posController::class, 'recentDraft'])->name('pos.recent.draft');
Route::get("pos/get-unpaid-jobs", [posController::class, 'getUnpaidJobs'])->name('pos.unpaid.jobs');
Route::get("pos/recent-workshop", [posController::class, 'recentWorkshop'])->name('pos.recent.workshop');
Route::get("pos/till-sale-data", [posController::class, 'TillSaleData'])->name('pos.till.sale.data');
Route::get("pos/all-sales", [posController::class, 'allSales'])->name('pos.all.sales');
Route::get("pos/sales-on-date", [posController::class, 'salesOnDate'])->name('pos.sales.on.date');
Route::get("pos/services-on-date", [posController::class, 'servicesOnDate'])->name('pos.services.on.date');

Route::get("pos/employee-today-wages", [posController::class, 'employeeTodayWages'])->name('pos.employee.today.wages');
Route::post("pos/pay-employee-today-wages", [posController::class, 'payEmployeeTodayWages'])->name('pos.pay.employee.today.wages');


Route::get("pos/order-search", [posController::class, 'orderSearch'])->name('pos.order.search');
Route::get("pos/get-cash-purchase-details-from-id", [posController::class, 'cashPurchaseDetailsFromId'])->name('pos.cash.purchase.details');
Route::get("pos/get-part-ex-details-from-id", [posController::class, 'partExDetailsFromId'])->name('pos.part.ex.details');

Route::get("pos/check-user-login", [posController::class, 'checkUserLogin'])->name('pos.check.user.login');
Route::get("pos/send-registration-link", [mailController::class, 'sendRegistrationLink'])->name('pos.send.registration.link');
Route::get("pos/delete-order/{id}", [posController::class, 'deleteOrder'])->name('pos.delete.order');


//POS Register
Route::get("pos/register/detele/{id}", [accountsController::class, 'deleteRegister'])->name('pos.delete.register');
Route::get("pos/deposits", [posController::class, 'posDeposits'])->name('pos.deposits');
Route::get("pos/workshop", [posController::class, 'posWorkshop'])->name('pos.workshop');
Route::get("pos/inventory", [posController::class, 'posInventory'])->name('pos.inventory');


Route::prefix('pos/customers')->middleware('check_login')->group(function () {
    Route::get("/check-customer-sales", [salesController::class, 'checkCustomerSales'])->name('check.customer.sales');
    Route::post("/check-customer-sales", [salesController::class, 'checkCustomerSales']);
});

//Sales
Route::prefix('admin/sales')->middleware('check_login')->group(function () {
    Route::middleware('user_role:is_reports')->group(function () {
        Route::get("/day-wise-sales", [salesController::class, 'dailySalesPage'])->name('view.day.sales');
        Route::post("/day-wise-sales", [salesController::class, 'dailySales']);
        Route::get("/daily-detail-sales", [salesController::class, 'dailyDetailSales'])->name('view.daily.detail.sales');
        Route::post("/daily-detail-sales", [salesController::class, 'dailyDetailSales']);
        Route::get("/monthly-detail-sales", [salesController::class, 'monthlyDetailSales'])->name('view.monthly.detail.sales');
        Route::post("/monthly-detail-sales", [salesController::class, 'monthlyDetailSales']);
        Route::get("/monthly-sales", [salesController::class, 'monthlySalesPage'])->name('view.monthly.sales');
        Route::post("/monthly-sales", [salesController::class, 'monthlySales']);
        Route::get("/type-wise-sales", [salesController::class, 'typeWiseSales'])->name('view.type.wise.sales');
        Route::post("/type-wise-sales", [salesController::class, 'typeWiseSales']);
        Route::get("/edit-daysheet/{id}", [salesController::class, 'EditDaySheet'])->name('edit.daysheet');
        Route::post("/edit-daysheet/{id}", [salesController::class, 'EditDaySheet']);

        Route::get("/dept-wise-sales", [salesController::class, 'DeptWiseSales'])->name('dept.wise.sales');
        Route::post("/dept-wise-sales", [salesController::class, 'DeptWiseSales']);
        Route::get("/product-wise-sales", [salesController::class, 'ProductWiseSales'])->name('product.wise.sales');
        Route::post("/product-wise-sales", [salesController::class, 'ProductWiseSales']);

        Route::get("/petty-cash-report", [salesController::class, 'PettyCashReportPage'])->name('petty.cash.report');
        Route::post("/petty-cash-report", [salesController::class, 'PettyCashReport']);


        Route::get("/detail-orders-list", [salesController::class, 'DetailOrdersList'])->name('view.detail.orders.list');

    });
    Route::get("/invoice/{id}", [salesController::class, 'salesInvoice'])->name('sales.invoice');
    Route::get("/workshop-slip/{id}", [salesController::class, 'workshopSlip'])->name('sales.workshop.slip');
    Route::post("/edit-invoice", [salesController::class, 'editSalesInvoice'])->name('edit.sales.invoice');
});


//Payroll
Route::prefix('admin/payroll')->middleware('check_login')->group(function () {
    Route::get("/add-payroll", [payrollController::class, 'addEmployeePayrollPage'])->name('payroll.add');
    Route::post("/add-payroll", [payrollController::class, 'addEmployeePayroll']);
    Route::get("/get-employees/{warehouse}", [payrollController::class, 'getEmployees']);
    Route::get("/edit-payroll/{id}", [payrollController::class, 'editEmployeePayrollPage'])->name('payroll.edit');
    Route::post("/edit-payroll", [payrollController::class, 'editEmployeePayroll'])->name('payroll.edit.save');
    Route::get("/settings", [payrollController::class, 'payrollSettings'])->name('payroll.settings');
    Route::get("/pay-wages", [payrollController::class, 'payWages'])->name('pay.wages');
    Route::post("/pay-wages", [payrollController::class, 'payWages']);

    Route::post("/pay-wages", [payrollController::class, 'payWages']);
});


Route::get("admin/google", [Files::class, 'googleDrive']);
//Route::get("admin/uploadImage", [Files::class, 'uploadImage']);
Route::post("admin/uploadImage", [Files::class, 'uploadImage']);


//Attendance
Route::prefix('attendance')->middleware('check_login')->group(function () {
    Route::get("/mark", [attendanceController::class, 'markAttendancePage'])->name('attendance.mark');
    Route::post("/mark", [attendanceController::class, 'markAttendancePage']);
    Route::post("/save", [attendanceController::class, 'saveAttendance'])->name('attendance.save');
    Route::post("/save-holiday", [attendanceController::class, 'saveHoliday'])->name('attendance.save.holiday');
    Route::get("/view", [attendanceController::class, 'viewAttendance'])->name('attendance.view');
    Route::post("/view", [attendanceController::class, 'viewAttendance']);
});



//Reports

Route::prefix('reports')->middleware('check_login')->group(function () {

    Route::middleware('user_role:is_reports')->group(function () {
        Route::get("/all-products-list", [reportsController::class, 'allProductsList'])->name('reports.all.products.list');
        Route::get("/category-products-list", [reportsController::class, 'categoryProductsList'])->name('reports.category.products.list');
        Route::get("/category-products-count", [reportsController::class, 'categoryProductsCount'])->name('reports.category.products.count');
        Route::get("/single-product-ledger", [reportsController::class, 'SingleProductLedger'])->name('reports.single.product.ledger');
        Route::post("/single-product-ledger", [reportsController::class, 'SingleProductLedger']);


        //Purchases
        Route::get("/category-wise-purchase", [reportsController::class, 'categoryWisePurchase'])->name('reports.category.wise.purchase');
        Route::post("/category-wise-purchase", [reportsController::class, 'categoryWisePurchase']);

        Route::get("/supplier-wise-purchase", [reportsController::class, 'supplierWisePurchase'])->name('reports.supplier.wise.purchase');
        Route::post("/supplier-wise-purchase", [reportsController::class, 'supplierWisePurchase']);



        //Sale
        Route::get("/sale", [reportsController::class, 'saleReportsPage'])->name('reports.sale');
        Route::post("/sale", [reportsController::class, 'saleReportsPage']);
    });
    Route::get("/sale/day-sheet", [reportsController::class, 'daySheetReportsPage'])->name('reports.day.sheet');
    Route::post("/sale/day-sheet", [reportsController::class, 'daySheetReportsSave'])->name('reports.daysheet.save');
});


//Sales
Route::middleware('check_login')->group(function () {
    Route::get("reports/sale/final-daysheet", [reportsController::class, 'daySheetFinalReportsPage'])->name('reports.final.daysheet');

    Route::get("admin/sales/daysheet-list", [reportsController::class, 'daysheetList'])->name('reports.daysheet.list');
    Route::post("admin/sales/daysheet-list", [reportsController::class, 'daysheetList']);

    Route::get("admin/sales/monthly-daysheet-summary", [reportsController::class, 'MonthlyDaysheetSummary'])->name('reports.monthly.daysheet.summary');
    Route::post("admin/sales/monthly-daysheet-summary", [reportsController::class, 'MonthlyDaysheetSummary']);

    Route::get("admin/sales/invoice-vat-report", [reportsController::class, 'InvoiceVatReport'])->name('reports.invoice.vat.report');
    Route::post("admin/sales/invoice-vat-report", [reportsController::class, 'InvoiceVatReport']);

    Route::get("admin/sales/monthly-vat-report", [reportsController::class, 'MonthlyVatReport'])->name('reports.monthly.vat.report');
    Route::post("admin/sales/monthly-vat-report", [reportsController::class, 'MonthlyVatReport']);

    Route::get("admin/sales/vat-summary-report", [reportsController::class, 'VatSummaryReport'])->name('reports.vat.summary.report');
    Route::post("admin/sales/vat-summary-report", [reportsController::class, 'VatSummaryReport']);


    //Payroll
    Route::get("reports/payroll", [reportsController::class, 'generatePayrollReport'])->name('reports.payroll');
    Route::post("reports/payroll", [reportsController::class, 'generatePayrollReport']);
    Route::get("reports/payroll-sheet", [reportsController::class, 'generatePayrollSheet'])->name('reports.payroll.sheet');
    Route::post("reports/payroll-sheet", [reportsController::class, 'generatePayrollSheet']);



    Route::get("reports/get-employee-from-type", [reportsController::class, 'getEmployeeFromType'])->name('reports.get-employee-from-type');



    //CashBook
    Route::get("accounting/cash-book-details", [accountsController::class, 'CashBookDetailsPage'])->name('cash.book.details');
    Route::post("accounting/cash-book-details", [accountsController::class, 'CashBookDetails']);
    Route::get("accounting/cash-book-entries", [accountsController::class, 'CashBookEntriesPage'])->name('cash.book.entries');
    Route::post("accounting/cash-book-entries", [accountsController::class, 'CashBookEntries']);
    Route::get("accounting/cash-book-entries/{id}", [accountsController::class, 'DeleteCashBookEntries'])->name('cash.book.delete');

});


//Online Orders
Route::get("online/orders", [reportsController::class, 'onlineOrdersPage'])->name('online.orders.page');
Route::get("online/orders/{id}", [reportsController::class, 'onlineOrderDetails'])->name('online.order.details');



//Accounts
Route::get("accounting/accounts-list", [accountsController::class, 'accountsList'])->name('accounts.list');
Route::post("accounting/accounts/save", [accountsController::class, 'saveAccounts'])->name('accounts.save');
Route::get("accounting/accounts/delete/{id}", [accountsController::class, 'deleteAccount'])->name('account.delete');



// Route::post("reports/save", [reportsController::class, 'savereports'])->name('reports.save');
// Route::post("reports/save-holiday", [reportsController::class, 'saveHoliday'])->name('reports.save.holiday');
// Route::get("reports/view", [reportsController::class, 'viewreports'])->name('reports.view');
// Route::post("reports/view", [reportsController::class, 'viewreports']);



//Mechanic
Route::get("admin/mechanic/timings", [mechanicController::class, 'addMechanic'])->name('add.mechanic');
Route::post("admin/mechanic/timings", [mechanicController::class, 'addMechanic']);
Route::get("admin/mechanic/get-timings", [mechanicController::class, 'getMechanicTimings'])->name('get.mechanic.timings');
Route::get("admin/mechanic/edit/{id}", [mechanicController::class, 'editMechanic'])->name('edit.mechanic');
Route::post("admin/mechanic/edit/{id}", [mechanicController::class, 'editMechanic']);
Route::post("admin/mechanic/delete/{id}", [mechanicController::class, 'deleteMechanic'])->name('delete.mechanic');
Route::get("admin/mechanic/view", [mechanicController::class, 'viewMechanic'])->name('view.mechanic');

Route::get("admin/workshop/view-all-jobs", [workshopController::class, 'viewWorkshopJobs'])->name('view.workshop.jobs');
Route::post("admin/workshop/view-all-jobs", [workshopController::class, 'viewWorkshopJobs']);

Route::get("admin/workshop/delete-job/{id}", [workshopController::class, 'deleteWorkshopJob'])->name('delete.workshop.job');
Route::get("admin/workshop/cancel-job/{id}", [workshopController::class, 'cancelWorkshopJob'])->name('cancel.workshop.job');
Route::get("admin/workshop/view-job/{id}", [workshopController::class, 'viewWorkshopJob'])->name('view.workshop.job');

// Route::post("admin/mechanic/monthly-sales", [mechanicController::class, 'monthlySales'])->name('view.monthly.sales');



//Paypal Routes
Route::post('paypal/payment', [PayPalController::class, 'payment'])->name('paypal.payment');
Route::get('paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.payment.cancel');
Route::get('paypal/payment/success', [PayPalController::class, 'success'])->name('paypal.payment.success');

// Auth::routes();
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//Sitemaps
Route::get('blog-sitemap.xml', [sitemapController::class, 'blogSitemap'])->name('blog.sitemap');
Route::get('product-sitemap.xml', [sitemapController::class, 'productSitemap'])->name('product.sitemap');




//Storage Path
Route::get('storage/{dir}/{filename}', function ($dir, $filename)
{
    $path = storage_path('app/'. $dir. "/" . $filename);
    if (!File::exists($path)) {
        abort(404);
    }

    $file = File::get($path);
    $type = File::mimeType($path);

    $response = Response::make($file, 200);
    $response->header("Content-Type", $type);

    return $response;
})->name('storage');
