<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        return view('admin.dashboard');
    }
    
    public function login()
    {
        return view('admin.login');
    }
    
    public function loginProcess(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        
        $admin = Admin::where('username', $request->username)->first();
        
        if ($admin && Hash::check($request->password, $admin->password)) {
            session()->put('status_login_admin', true);
            session()->put('a_global', $admin);
            session()->put('admin_id', $admin->admin_id);
            
            return redirect()->route('admin.dashboard');
        }
        
        return back()->with('error', 'Username atau password salah!');
    }
    
    public function register()
    {
        return view('admin.register');
    }
    
    public function registerProcess(Request $request)
    {
        $request->validate([
            'admin_name' => 'required|string|max:25',
            'username' => 'required|string|max:25|unique:tb_admin,username',
            'password' => 'required|string|min:6',
            'admin_telp' => 'required|string|max:20',
            'admin_email' => 'required|email|max:50'
        ]);
        
        Admin::create([
            'admin_name' => $request->admin_name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'admin_telp' => $request->admin_telp,
            'admin_email' => $request->admin_email
        ]);
        
        return redirect()->route('admin.login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
    
    public function logout()
    {
        session()->flush();
        return redirect()->route('admin.login');
    }
    
    public function profile()
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $admin = Admin::find(session('admin_id'));
        
        return view('admin.profile', compact('admin'));
    }
    
    public function updateProfile(Request $request)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $request->validate([
            'nama' => 'required|string|max:25',
            'user' => 'required|string|max:25',
            'hp' => 'required|string|max:20',
            'email' => 'required|email|max:50'
        ]);
        
        $admin = Admin::find(session('admin_id'));
        $admin->update([
            'admin_name' => ucwords($request->nama),
            'username' => $request->user,
            'admin_telp' => $request->hp,
            'admin_email' => $request->email
        ]);
        
        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diupdate!');
    }
    
    public function categories()
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $categories = Category::orderBy('category_id', 'desc')->get();
        
        return view('admin.categories', compact('categories'));
    }
    
    public function addCategory(Request $request)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $request->validate([
            'nama' => 'required|string|max:25|unique:tb_category,category_name'
        ]);
        
        Category::create([
            'category_name' => ucwords($request->nama)
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan!');
    }
    
    public function editCategory($id)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $category = Category::findOrFail($id);
        
        return view('admin.edit_category', compact('category'));
    }
    
    public function updateCategory(Request $request, $id)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $request->validate([
            'nama' => 'required|string|max:25'
        ]);
        
        $category = Category::findOrFail($id);
        $category->update([
            'category_name' => ucwords($request->nama)
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diupdate!');
    }
    
    public function deleteCategory($id)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $category = Category::findOrFail($id);
        $category->delete();
        
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus!');
    }
    
    public function products()
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $products = Product::with('category')->orderBy('product_id', 'desc')->get();
        
        return view('admin.products', compact('products'));
    }
    
    public function addProduct()
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $categories = Category::all();
        
        return view('admin.add_product', compact('categories'));
    }
    
    public function storeProduct(Request $request)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $request->validate([
            'kategori' => 'required|exists:tb_category,category_id',
            'nama' => 'required|string|max:50',
            'harga' => 'required|integer',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,gif',
            'deskripsi' => 'required|string',
            'status' => 'required|in:0,1'
        ]);
        
        $imageName = 'produk' . time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('images/menu'), $imageName);
        
        Product::create([
            'category_id' => $request->kategori,
            'product_name' => $request->nama,
            'product_price' => $request->harga,
            'product_description' => $request->deskripsi,
            'product_image' => $imageName,
            'product_status' => $request->status
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan!');
    }
    
    public function editProduct($id)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $product = Product::findOrFail($id);
        $categories = Category::all();
        
        return view('admin.edit_product', compact('product', 'categories'));
    }
    
    public function updateProduct(Request $request, $id)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $request->validate([
            'kategori' => 'required|exists:tb_category,category_id',
            'nama' => 'required|string|max:50',
            'harga' => 'required|integer',
            'rating' => 'nullable|numeric|between:0,5',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'deskripsi' => 'required|string',
            'status' => 'required|in:0,1'
        ]);
        
        $product = Product::findOrFail($id);
        
        $imageName = $product->product_image;
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if (file_exists(public_path('images/menu/' . $product->product_image))) {
                unlink(public_path('images/menu/' . $product->product_image));
            }
            
            $imageName = 'produk' . time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images/menu'), $imageName);
        }
        
        $product->update([
            'category_id' => $request->kategori,
            'product_name' => $request->nama,
            'product_price' => $request->harga,
            'average_rating' => $request->rating ?? $product->average_rating,
            'product_description' => $request->deskripsi,
            'product_image' => $imageName,
            'product_status' => $request->status
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diupdate!');
    }
    
    public function deleteProduct($id)
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $product = Product::findOrFail($id);
        
        // Hapus gambar
        if (file_exists(public_path('images/menu/' . $product->product_image))) {
            unlink(public_path('images/menu/' . $product->product_image));
        }
        
        $product->delete();
        
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus!');
    }
    
    public function transactions()
    {
        if (!session()->has('status_login_admin')) {
            return redirect()->route('admin.login');
        }
        
        $transactions = Transaction::with('product')->orderBy('transaction_date', 'desc')->get();
        
        return view('admin.transactions', compact('transactions'));
    }
    
    public function updateTransactionStatus(Request $request)
    {
        if (!session()->has('status_login_admin')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'transaction_id' => 'required|integer|exists:tb_transactions,transaction_id',
            'status' => 'required|in:paid,cancelled,pending'
        ]);

        $transaction = Transaction::find($data['transaction_id']);
        $transaction->status = $data['status'];
        $transaction->save();

        return response()->json([
            'success' => true,
            'status' => $transaction->status,
            'transaction_id' => $transaction->transaction_id
        ]);
    }

    public function transactionsStatus()
    {
        if (!session()->has('status_login_admin')) {
            return response()->json(['success' => false, 'message' => 'Not authorized'], 403);
        }

        $transactions = Transaction::select('transaction_id','order_code','status','transaction_date')
            ->orderBy('transaction_date','desc')
            ->get();

        return response()->json([
            'success' => true,
            'transactions' => $transactions->map(function($t){
                return [
                    'transaction_id' => $t->transaction_id,
                    'order_code' => $t->order_code,
                    'status' => $t->status,
                    'transaction_date' => $t->transaction_date ? $t->transaction_date->toDateTimeString() : null
                ];
            })->all()
        ]);
    }
}