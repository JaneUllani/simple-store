<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
class PaymentController extends Controller
{
public function pay(Order $order)
{
// Make sure the order belongs to the logged in user
if ($order->user_id !== Auth::id()) {
abort(403);
}
<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
class PaymentController extends Controller
{
public function pay(Order $order)
{
// Make sure the order belongs to the logged in user
if ($order->user_id !== Auth::id()) {
abort(403);
}
<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
class PaymentController extends Controller
{
public function pay(Order $order)
{
// Make sure the order belongs to the logged in user
if ($order->user_id !== Auth::id()) {
abort(403);
}