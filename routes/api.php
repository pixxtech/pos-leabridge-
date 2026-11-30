<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\ValidAppRequest;

use App\Http\Controllers\viewsController;
use App\Http\Controllers\warehouseController;
use App\Http\Controllers\workshopController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\productController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductType;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\StockDetails;
use Illuminate\Support\Facades\Http;


Route::get("get-all-products", [ApiController::class, 'ProductsUpdateDatabase']);

Route::get('/', function (Request $request) {
    return "working";
});


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware([ValidAppRequest::class])->group(function () {
    Route::get("get-all-warehouses", [warehouseController::class, 'getAllWarehouses']);
    Route::get("sales-report", [ApiController::class, 'SalesReport']);
    Route::get("detail-sales-report", [ApiController::class, 'DetailSalesReport']);
    Route::get("comparison-report-by-type", [ApiController::class, 'ComparisonReportByType']);
    Route::get("transaction-report", [ApiController::class, 'TransactionReport']);

});

//Wordpress Plugin
Route::prefix('/wordpress')->group(function () {
    Route::get("get-all-warehouses", [warehouseController::class, 'getAllWarehouses']);
    Route::post("save-booking-on-server", [workshopController::class, 'saveBookingOnServer']);
});


Route::post("/pos/workshop/pending-jobs", [ApiController::class, 'pendingJobs'])->name('api.pos.jobs');
Route::get("sample-check", [ApiController::class, 'SampleCheck']);




Route::get("get-all-employee-attendance", [ApiController::class, 'GetAllEmployeeAttendance']);

//new Software Calls
Route::post("get-all-warehouses", [warehouseController::class, 'getAllWarehouses']);

Route::post("product/add", [productController::class, 'v2addProduct']);
Route::post("product/edit", [productController::class, 'v2editProduct']);
Route::post("product/edit-bulk", [productController::class, 'v2editBulkProducts']);
Route::post("product/import", [productController::class, 'v2importProducts']);



 



