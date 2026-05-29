<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\User;
use App\Services\LicenseKeyGeneratorService;
use Illuminate\Http\Request;

class AdminLicenseController extends Controller
{
    protected $data = [];

    public function index()
    {
        $this->data['title'] = 'Licenses';

        $query = License::query();

        if ($search = request('search')) {
            $query->where('license_key', 'like', "%{$search}%")
                ->orWhereHas('order', function ($q) use ($search) {
                    $q->where('order_reference', 'like', "%{$search}%");
                })
                ->orWhereHas('order.items', function ($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%");
                });
        }

        if ($userId = request('user')) {
            $query->whereHas('order', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            });
        }

        if ($expiry = request('status')) {
            if ($expiry == 'active') {
                $query->whereNull('expiry_date')->orWhere('expiry_date', '>', now());
            } elseif ($expiry == 'expired') {
                $query->where('expiry_date', '<', now());
            }
        }

        $this->data['licenses'] = $query->paginate(10);
        $this->data['users'] = User::whereHas('orders.licenses')->distinct()->get();

        return view('admin.license.index', $this->data);
    }

    public function show($id)
    {
        $license = License::findOrFail($id);

        $this->data['license'] = $license;

        return view('admin.license.show', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Create Manual License';
        $this->data['users'] = User::with('billingAddress')->get();
        return view('admin.license.create', $this->data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_name' => 'required|string|max:255',
            'expiry_date' => 'nullable|date',
            'max_activations' => 'nullable|numeric|min:1',
        ]);

        $generator = app(LicenseKeyGeneratorService::class);
        $key = $generator->generate($validatedData['user_id'], null);

        License::create([
            'license_key' => $key,
            'user_id' => $validatedData['user_id'],
            'order_id' => null,
            'product_name' => $validatedData['product_name'],
            'expiry_date' => $validatedData['expiry_date'] ?? null,
            'max_activations' => $validatedData['max_activations'] ?? null,
            'activation_count' => 0,
            'is_revoked' => false,
        ]);

        return redirect()->route('ch-admin.license.index')->with('success', 'License created successfully.');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'expiry_date' => 'nullable|date',
            'activation_count' => 'nullable|numeric|min:0',
            'max_activations' => 'nullable|numeric|min:1',
            'allowed_ips' => 'nullable|string',
            'allowed_domains' => 'nullable|string',
        ]);

        $license = License::findOrFail($id);

        $allowedIpsString = $validatedData['allowed_ips'] ?? null;
        $allowedIpsArray = [];
        if (!is_null($allowedIpsString) && trim($allowedIpsString) !== '') {
            $allowedIpsArray = array_map('trim', explode(',', $allowedIpsString));
            // Basic self-validation since we dropped the array rule
            foreach ($allowedIpsArray as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                    return back()->withErrors(['allowed_ips' => "The IP '$ip' is invalid."])->withInput();
                }
            }
        }

        $allowedDomainsString = $validatedData['allowed_domains'] ?? null;
        $allowedDomainsArray = [];
        if (!is_null($allowedDomainsString) && trim($allowedDomainsString) !== '') {
            $allowedDomainsArray = array_map('trim', explode(',', $allowedDomainsString));
        }

        $license->update([
            'expiry_date' => $validatedData['expiry_date'] ?? null,
            'activation_count' => $validatedData['activation_count'] ?? null,
            'max_activations' => $validatedData['max_activations'] ?? null,
            'allowed_ips' => $allowedIpsArray,
            'allowed_domains' => $allowedDomainsArray,
        ]);

        return redirect()->back()->with('success', 'License updated successfully.');
    }

    public function revoke($id)
    {
        $license = License::findOrFail($id);

        if ($license->is_revoked) {
            return redirect()->back()->with('error', 'License is already revoked.');
        }

        $license->update(['is_revoked' => true]);

        return redirect()->back()->with('success', 'License revoked successfully.');
    }

    public function unRevoke($id)
    {
        $license = License::findOrFail($id);

        if (!$license->is_revoked) {
            return redirect()->back()->with('error', 'License is not revoked.');
        }

        $license->update(['is_revoked' => false]);

        return redirect()->back()->with('success', 'License reinstated successfully.');
    }
}
