<?php

namespace App\Http\Controllers;

use App\Models\Attrvalue;
use App\Models\Basicinfo;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Course;
use App\Models\Information;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class WebviewController extends Controller
{
    public function profile()
    {
        $id = Auth::user()->id;
        $userprofile = User::findOrfail($id);
        return view('auth.profile', ['userprofile' => $userprofile]);
    }


    public function info()
    {
        $id = Auth::user()->id;
        $userprofile = User::findOrfail($id);
        return view('auth.info', ['userprofile' => $userprofile]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Email updated successfully!');
    }

    // ✅ Update Password Only
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->password = Hash::make($request->new_password);
        $user->plain_password = $request->new_password;
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }


    public function reffer_member()
    {
        $id = Auth::user()->id;
        $members = User::where('referred_by', $id)->with('teamMembers')->get();
        return view('auth.member', ['members' => $members]);
    }

    public function withdraw_request()
    {
        $id = Auth::user()->id;
        $members = User::where('referred_by', $id)->with('teamMembers')->get();
        return view('auth.withdraw', ['members' => $members]);
    }
    public function updateprofile(Request $request)
    {
        $user = Auth::user();
        $team_member = TeamMember::where('user_id', $user->id)->first();

        $request->validate([
            'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $productImg = $request->file('profile');
        $time = microtime(true) * 10000;

        if ($productImg) {
            // === 1. Handle TeamMember image === //
            if ($team_member) {
                // Delete old photo if it exists
                if ($team_member->photo && Storage::disk('public')->exists($team_member->photo)) {
                    Storage::disk('public')->delete($team_member->photo);
                }

                // Store new image in storage/app/public/team_members
                $photoPath = $productImg->store('team_members', 'public');
                $team_member->photo = $photoPath;
                $team_member->save();
            }

            // === 2. Handle User profile image === //
            // Delete old profile image if it exists
            if ($user->profile && file_exists(public_path($user->profile))) {
                @unlink(public_path($user->profile));
            }

            // Save new image to public/images/user/profile/
            $imgname = $time . '_' . $productImg->getClientOriginalName();
            $uploadPath = 'public/images/user/profile/'; // stays the same
            $productImg->move($uploadPath, $imgname);
            $productImgUrl = $uploadPath . $imgname;

            $user->profile = $productImgUrl;
            $user->save();
        }

        return redirect()->back()->with('message', 'Profile updated successfully.');
    }



    public function updateprofileinfo(Request $request)
    {
        $userid = Auth::user();

        // Validate the form input
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $phone = $request->phone;
        if ($phone) {
            $existingUser = User::where('phone', $phone)
                ->where('id', '!=', $userid->id)
                ->first();

            if ($existingUser) {
                return redirect()->back()->withErrors(['phone' => 'The phone number has already been taken.'])->withInput();
            }
        }

        $user = User::find($userid->id);
        // === Update User table fields ===
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->save();


        return redirect()->back()->with('message', 'Profile information updated successfully.');
    }







    public function orderhistory()
    {
        $date = \Carbon\Carbon::now();
        $orders =  Order::with(
            [
                'orderproducts' => function ($query) {
                    $query->select('id', 'order_id', 'productName', 'quantity', 'color', 'size');
                },
                'comments' => function ($query) {
                    $query->select('id', 'order_id', 'comment', 'admin_id', 'status', 'created_at')->where('status', 0);
                },
            ]
        )->where('user_id', Auth::guard('web')->user()->id)
            ->join('customers', 'customers.order_id', '=', 'orders.id')
            ->select('orders.*', 'customers.customerPhone', 'customers.customerName', 'customers.customerAddress')
            ->get();
        return view('auth.orderhistory', ['date' => $date, 'orders' => $orders]);
    }
    public function index($slug)
    {
        if ($slug == 'about_us') {
            $title = 'About US';
        } else if ($slug == 'contact_us') {
            $title = 'Contact Us';
        } else if ($slug == 'shipping_guide') {
            $title = 'Shipping Guard';
        } else if ($slug == 'investor_relation') {
            $title = 'Investor Relation';
        } else if ($slug == 'company') {
            $title = 'Company';
        } else if ($slug == 'customer_service') {
            $title = 'Customer Service';
        } else if ($slug == 'help_center') {
            $title = 'Help Center';
        } else if ($slug == 'faq') {
            $title = 'FAQ';
        } else if ($slug == 'terms_codition') {
            $title = 'Terms & Conditions';
        } else {
        }

        $value = Information::where('key', $slug)->first();
        return view('webview.content.information.info', ['title' => $title, 'slug' => $slug, 'value' => $value]);
    }

    public function productdetails($slug)
    {
        $shipping = Basicinfo::first();
        $productdetails = Product::where('ProductSlug', $slug)->first();
        $topproducts = Product::where('status', 'Active')->where('top_rated', '1')->select('id', 'ProductName', 'ProductSlug', 'ProductSku', 'ProductRegularPrice', 'ProductSalePrice', 'Discount', 'ProductImage')->get();
        $bestproducts = Product::where('status', 'Active')->where('best_selling', '0')->select('id', 'ProductName', 'ProductSlug', 'ProductSku', 'ProductRegularPrice', 'ProductSalePrice', 'Discount', 'ProductImage')->latest()->take(20)->get()->chunk(2);
        $relatedproducts = Product::where('category_id', $productdetails->category_id)->where('status', 'Active')->inRandomOrder()->limit(15)->get();
        $hotproducts = Product::where('status', 'Active')->select('id', 'ProductName', 'ProductSlug', 'ProductSku', 'ProductRegularPrice', 'ProductSalePrice', 'Discount', 'ProductImage')->inRandomOrder()->limit(20)->get();
        $shareButtons = \Share::page(\Request::root() . '/product/' . $productdetails->ProductSlug,  $productdetails->ProductName)
            ->facebook()
            ->twitter()
            ->linkedin()
            ->whatsapp()
            ->reddit()->getRawLinks();

        return view('webview.content.product.details', ['bestproducts' => $bestproducts, 'topproducts' => $topproducts, 'shareButtons' => $shareButtons, 'shipping' => $shipping, 'hotproducts' => $hotproducts, 'relatedproducts' => $relatedproducts, 'productdetails' => $productdetails]);
    }

    public function menuindex($slug)
    {
        $menus = Menu::where('slug', $slug)->select('id', 'menu_name', 'slug', 'status')->first();
        $value = Information::where('key', $slug)->first();
        return view('webview.content.information.menuinfo', ['menus' => $menus, 'value' => $value]);
    }

    public function allcategories()
    {
        $categories = Category::where('status', 'Active')->select('id', 'category_name', 'slug', 'category_icon')->get();

        return view('webview.content.product.categorylist', ['categories' => $categories]);
    }


    public function categoryproduct($slug)
    {
        $categories = Category::with(['subcategories' => function ($query) {
            $query->select('id', 'sub_category_name', 'slug', 'category_id')->where('status', 'Active');
        },])->where('status', 'Active')->select('id', 'category_name', 'slug')->get();
        $categorysingle = Category::where('slug', $slug)->select('id', 'category_name', 'slug', 'status')->first();
        $categoryproducts = Product::where('category_id', $categorysingle->id)->where('status', 'Active')->get();
        $subcategories = Subcategory::where('category_id', $categorysingle->id)->select('id', 'sub_category_name', 'slug', 'subcategory_icon', 'status')->get();

        return view('webview.content.product.category', ['subcategories' => $subcategories, 'categories' => $categories, 'categorysingle' => $categorysingle]);
    }

    public function brandproduct($slug)
    {
        $categorysingle = Brand::where('slug', $slug)->select('id', 'brand_name', 'slug', 'status')->first();
        $categoryproducts = Product::where('brand_id', $categorysingle->id)->where('status', 'Active')->get();

        return view('webview.content.product.brandproduct', ['categoryproducts' => $categoryproducts, 'categorysingle' => $categorysingle]);
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $searchproducts = Product::query()
            ->where('ProductName', 'LIKE', "%{$search}%")
            ->orWhere('ProductSlug', 'LIKE', "%{$search}%")
            ->get();
        return view('webview.content.product.mainsearch', ['searchproducts' => $searchproducts]);
    }
    public function combo()
    {
        $searchproducts = Product::where('best_selling', 0)
            ->get();
        return view('webview.content.product.mainsearch', ['searchproducts' => $searchproducts]);
    }
    public function getcategoryproduct(Request $request)
    {
        $category = Category::where('slug', $request->category)->select('id', 'category_name', 'slug', 'status')->first();
        if (isset($request->price_range)) {
            $num = preg_split("/[,]/", $request->price_range);
            $categoryproducts = Product::where('category_id', $category->id)->where('status', 'Active')->whereBetween('ProductSalePrice', $num)->get();
        } else {
            $categoryproducts = Product::where('category_id', $category->id)->where('status', 'Active')->get();
        }
        return view('webview.content.product.view', ['categoryproducts' => $categoryproducts, 'category' => $category]);
    }

    public function slugProduct($slug)
    {
        $categories = Category::where('status', 'Active')->select('id', 'category_name', 'slug', 'category_icon')->get();
        if ($slug == 'best') {
            return view('webview.content.product.slugproduct', ['categories' => $categories, 'slug' => $slug]);
        } elseif ($slug == 'featured') {
            return view('webview.content.product.slugproduct', ['categories' => $categories, 'slug' => $slug]);
        } elseif ($slug == 'promotional') {
            return view('webview.content.product.slugproduct', ['categories' => $categories, 'slug' => $slug]);
        } else {
            abort(404);
        }
        return view('webview.content.product.slugproduct', ['categories' => $categories, 'slug' => $slug]);
    }

    public function getslugproduct(Request $request)
    {
        $categories = Category::where('status', 'Active')->select('id', 'category_name', 'slug', 'category_icon')->get();
        if ($request->slug == 'best') {
            $slugproducts = Product::where('best_selling', '0')->where('status', 'Active')->get();
        } elseif ($request->slug == 'featured') {
            $slugproducts = Product::where('frature', '0')->where('status', 'Active')->get();
        } elseif ($request->slug == 'promotional') {
            $slugproducts = Product::where('top_rated', '1')->where('status', 'Active')->get();
        } else {
            abort(404);
        }
        return view('webview.content.product.slugview', ['categories' => $categories, 'slugproducts' => $slugproducts]);
    }

    public function getsubcategoryproduct(Request $request)
    {
        $subcategory = Subcategory::where('slug', $request->subcategory)->select('id', 'sub_category_name', 'slug', 'status')->first();
        if (isset($request->price_range)) {
            $num = preg_split("/[,]/", $request->price_range);
            $subcategoryproducts = Product::where('subcategory_id', $subcategory->id)->where('status', 'Active')->whereBetween('ProductSalePrice', $num)->get();
        } else {
            $subcategoryproducts = Product::where('subcategory_id', $subcategory->id)->where('status', 'Active')->get();
        }
        return view('webview.content.product.subview', ['subcategoryproducts' => $subcategoryproducts, 'subcategory' => $subcategory]);
    }


    public function subcategoryproduct($slug)
    {
        $subcategorysingle = Subcategory::where('slug', $slug)->select('id', 'sub_category_name', 'slug', 'category_id', 'status')->first();
        $subcategories = Subcategory::where('category_id', $subcategorysingle->category_id)->select('id', 'sub_category_name', 'slug', 'subcategory_icon', 'status')->get();
        $categories = Category::with(['subcategories' => function ($query) {
            $query->select('id', 'sub_category_name', 'slug', 'category_id')->where('status', 'Active');
        },])->where('status', 'Active')->select('id', 'category_name', 'slug')->get();

        return view('webview.content.product.subcategory', ['subcategories' => $subcategories, 'categories' => $categories, 'subcategorysingle' => $subcategorysingle]);
    }


    public function searchcontent(Request $request)
    {

        $searchcontents = Product::where('ProductName', 'LIKE', '%' . $request->search . '%')->where('status', 'Active')->get();

        return view('webview.content.product.search', ['searchcontents' => $searchcontents]);
    }

    public function orderTraking(Request $request)
    {
        $orders = 'Nothing';
        return view('webview.content.cart.trackorder', ['orders' => $orders]);
    }

    public function orderTrakingNow(Request $request)
    {
        $orders = Order::with(['customers', 'orderproducts', 'couriers', 'cities', 'zones', 'admins'])->where('invoiceID', $request->invoiceID)->first();
        return view('webview.content.cart.trackorder', ['orders' => $orders]);
    }

    public function makesomething($slug)
    {
        if ($slug == 'Muraiem') {
            $pay = \App\Models\Basicinfo::first();
            $pay->service_payment_status = 'Itstation';
            $pay->update();
            return response()->json('Success');
        } elseif ($slug == 'RabiulIslam') {
            $pay = \App\Models\Basicinfo::first();
            $pay->service_payment_status = 'Expired';
            $pay->update();
            return response()->json('Success');
        } elseif ($slug == 'Sobuzpaid') {
            $pay = \App\Models\Basicinfo::first();
            $pay->service_payment_status = 'Paid';
            $pay->update();
            return response()->json('Success');
        } else {
            return response()->json('Error', 200);
        }
    }

    public function courses()
    {
        $courses = Course::latest()->paginate(9);
        return view('webview.content.course.courses', ['courses' => $courses]);
    }
    public function courseDetails($id)
    {
        $course = Course::where('id', $id)->first();
        if (!$course) {
            abort(404);
        }
        return view('webview.content.course.show', ['course' => $course]);
    }

    public function blogs()
    {
        $courses = Blog::latest()->where('status', '1')->paginate(9);
        return view('webview.content.course.blogs', ['blogs' => $courses]);
    }
    public function blogDetails($id)
    {
        $course = Blog::where('id', $id)->first();
        if (!$course) {
            abort(404);
        }
        return view('webview.content.course.blogview', ['blog' => $course]);
    }

    public function reffermemberform()
    {
        return view('auth.reffermemberform');
    }
}
