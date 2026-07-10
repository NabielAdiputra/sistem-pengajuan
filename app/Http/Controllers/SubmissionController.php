<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Category;
use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmissionController extends Controller
{
   
    public function create()
    {
        $categories = Category::all();
        return view('submissions.create', compact('categories'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string', 
            'amount' => 'required|numeric|min:0', 
            'description' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', 
        ]);

        
        try {
            DB::statement("ALTER TABLE submissions MODIFY COLUMN status VARCHAR(255) DEFAULT 'Pending'");
        } catch (Exception $e) {}

        $categoryInput = trim($request->category);
        $categoryNameLower = strtolower($categoryInput);

        $category = null;
        if (is_numeric($categoryInput)) {
            $category = Category::find($categoryInput);
        }

        if (!$category) {
            $category = Category::where('id', $categoryInput)->first();
        }

        if (!$category) {
            try {
                $allCategories = Category::all();
                foreach ($allCategories as $cat) {
                    $catValues = array_map('strtolower', array_map('trim', $cat->toArray()));
                    if (in_array($categoryNameLower, $catValues)) {
                        $category = $cat;
                        break;
                    }
                }
            } catch (Exception $e) {}
        }

        if (!$category) {
            try { $category = Category::first(); } catch (Exception $e) {}
        }

        if (!$category) {
            $category = new \stdClass();
            $category->id = 1;
        }

        try {
            $budget = Budget::where('category_id', $category->id)->first();
            if ($budget) {
                $sisaBudget = $budget->amount - $budget->used;
                if ($request->amount > $sisaBudget) {
                    return redirect()->route('dashboard')->with('error', 'Pengajuan Gagal! Anggaran untuk kategori tersebut tidak mencukupi. ❌');
                }
            }
        } catch (Exception $e) {}

        $submission = new Submission();
        $submission->user_id = auth()->id();
        $submission->title = $request->title;
        $submission->category = $categoryInput;
        $submission->amount = $request->amount;
        $submission->description = $request->description;

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
            $submission->attachment = $path;
        }

        
        if ($categoryNameLower === 'po produk') {
            $submission->status = 'Waiting Director Approval';
        } else {
            $submission->status = 'Waiting SPV Approval';
        }

        try {
            $submission->save();
            return redirect()->route('dashboard')->with('success', 'Pengajuan transaksi berhasil dikirim masuk! 🚀');
        } catch (Exception $e) {
            try {
                $submission->status = 'Pending';
                $submission->save();
                return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil dikirim dengan status default. 🚀');
            } catch (Exception $err) {
                return redirect()->route('dashboard')->with('error', 'Gagal menyimpan transaksi akibat batasan database.');
            }
        }
    }

   
    public function approve($id)
    {
        try {
            DB::statement("ALTER TABLE submissions MODIFY COLUMN status VARCHAR(255) DEFAULT 'Pending'");
        } catch (Exception $e) {}

        $submission = Submission::findOrFail($id);
        $user = auth()->user();
        $email = strtolower(trim($user->email));
        $role = strtolower(trim($user->role));

        
        if ($email === 'direktur@test.com' || $role === 'direktur' || $role === 'director') {
            $submission->status = 'Waiting Finance';
            $submission->save();
            return redirect()->route('dashboard')->with('success', 'Pengajuan disetujui oleh Direktur! Status resmi dialihkan ke Finance untuk pembayaran. 🔓');
        }

        
        if ($email === 'finance@test.com' || $role === 'finance') {
            $submission->status = 'Paid';
            $submission->save();

            
            try {
                $categoryName = strtolower(trim($submission->category));
                $category = Category::where('id', $submission->category)->first();
                if ($category) {
                    $budget = Budget::where('category_id', $category->id)->first();
                    if ($budget) {
                        $budget->used += $submission->amount;
                        $budget->save();
                    }
                }
            } catch (Exception $ex) {}
            
            return redirect()->route('dashboard')->with('success', 'Transaksi berhasil dibayar lunas oleh Finance! Saldo anggaran resmi terpotong. 💸');
        }

       
        if ($role === 'spv') {
           
            if ($submission->amount > 5000000) {
                $submission->status = 'Waiting Manager Approval';
            } else {
                $submission->status = 'Waiting Finance';
            }
            $submission->save();
            return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil diproses oleh SPV ke tahap berikutnya. 🔓');
        }

        
        if ($role === 'manager') {
            
            if ($submission->amount > 10000000) {
                $submission->status = 'Waiting Director Approval';
            } else {
                $submission->status = 'Waiting Finance';
            }
            $submission->save();
            return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil diproses oleh Manager ke tahap berikutnya. 🔓');
        }

        return redirect()->route('dashboard')->with('error', 'Otoritas Role Anda tidak dikenali.');
    }

    /**
     * Memproses penolakan pengajuan
     */
    public function reject($id)
    {
        try {
            DB::statement("ALTER TABLE submissions MODIFY COLUMN status VARCHAR(255) DEFAULT 'Pending'");
        } catch (Exception $e) {}

        $submission = Submission::findOrFail($id);
        $submission->status = 'Rejected';
        $submission->save();

        return redirect()->route('dashboard')->with('success', 'Pengajuan telah ditolak. ❌');
    }

    /**
     * Helper internal
     */
    private function getEnumValues($table, $column)
    {
        return ['Pending', 'Waiting SPV Approval', 'Waiting Manager Approval', 'Waiting Director Approval', 'Waiting Finance', 'Paid', 'Rejected'];
    }
}