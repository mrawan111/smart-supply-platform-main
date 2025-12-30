<?php

namespace App\Livewire\Front\Partials;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Header extends Component
{
    use WithFileUploads;

    // Modal States
    public $showLoginModal = false;
    public $showRegisterModal = false;

    // Login Form
    public $email = '';
    public $password = '';
    public $remember = false;

    // Register Form
    public $name = '';
    public $registerEmail = '';
    public $phone = '';
    public $registerPassword = '';
    public $accountType = 'client'; // default to client
    public $companyName = '';
    public $documents;
    public $agreeTerms = false;

    // Validation Rules
    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'registerEmail' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'registerPassword' => 'required|string|min:8',
            'agreeTerms' => 'accepted',
        ];

        // Add seller-specific rules
        if ($this->accountType === 'seller') {
            $rules['companyName'] = 'required|string|max:255';
            $rules['documents'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:10240'; // 10MB max
        }

        return $rules;
    }

    // Custom validation messages (optional)
    protected $messages = [
        'registerEmail.required' => 'البريد الإلكتروني مطلوب',
        'registerEmail.email' => 'البريد الإلكتروني غير صحيح',
        'registerEmail.unique' => 'البريد الإلكتروني مسجل بالفعل',
        'name.required' => 'الاسم مطلوب',
        'phone.required' => 'رقم الهاتف مطلوب',
        'registerPassword.required' => 'كلمة المرور مطلوبة',
        'registerPassword.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
        'agreeTerms.accepted' => 'يجب الموافقة على الشروط والأحكام',
        'companyName.required' => 'اسم الشركة مطلوب',
        'documents.required' => 'المستندات مطلوبة',
    ];

    // Open Login Modal
    public function openLoginModal()
    {
        $this->showLoginModal = true;
        $this->showRegisterModal = false;
        $this->resetValidation();
    }

    // Open Register Modal
    public function openRegisterModal()
    {
        $this->showRegisterModal = true;
        $this->showLoginModal = false;
        $this->resetValidation();
    }

    // Close All Modals
    public function closeModals()
    {
        $this->showLoginModal = false;
        $this->showRegisterModal = false;
        $this->resetForm();
    }

    // Set Account Type (Client or Seller)
    public function setAccountType($type)
    {
        $this->accountType = $type;
        $this->resetValidation(['companyName', 'documents']);
    }

    // Login Method
public function login()
{
    // ✅ Step 1: Validate input
    $this->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    // ✅ Step 2: Attempt login with active status
    if (Auth::attempt([
        'email' => $this->email,
        'password' => $this->password,
        'status' => 'active'
    ], $this->remember)) {

        // ✅ Step 3: Regenerate session for security
        session()->regenerate();

        // ✅ Step 4: Determine redirect path based on role
        $user = Auth::user();
        $redirectPath = match ($user->role) {
            'customer' => '/customer/dashboard',
            'vendor' => '/employee/dashboard',
            'owner' => '/employee/dashboard',
            'employee' => '/employee/dashboard', 
            'admin' => '/admin/dashboard',
            'manager' => '/admin/dashboard',
            default => '/customer/dashboard',
        };

        // ✅ Step 5: Show success notification
        notify()->success('✅ Successfully logged in! Welcome back, ' . $user->name . '.');

        // ✅ Step 6: Redirect to intended or role-based dashboard
        return redirect()->intended($redirectPath);
    }

    // ❌ Step 7: Invalid credentials
    $this->addError('email', '❌ بيانات الدخول غير صحيحة أو الحساب غير نشط.');
}


    // Register Method
    public function register()
    {
        $this->validate();

        try {
            // Handle file upload for sellers
            $documentPath = null;
            if ($this->accountType === 'seller' && $this->documents) {
                $documentPath = $this->documents->store('documents', 'public');
            }

            // Create user
            $user = User::create([
                'name' => $this->name,
                'email' => $this->registerEmail,
                'phone' => $this->phone,
                'password' => Hash::make($this->registerPassword),
                'role' => $this->accountType === 'seller' ? 'owner' : 'customer',
                'company_name' => $this->accountType === 'seller' ? $this->companyName : null,
                'documents' => $documentPath,
                'status' =>  'pending' , // Sellers need approval
                // 'status' => $this->accountType === 'seller' ? 'pending' : 'active', // Sellers need approval
            ]);

            // Auto login after registration
            Auth::login($user);
            session()->regenerate();

            // Redirect with success message => 
             notify()->success('Your registration was successful. Please wait for managerial approval. You will be notified via SMS or email once your account is activated.');
  
            return redirect()->intended('/');
            // return redirect()->intended($this->accountType === 'seller' ? '/seller/dashboard' : '/client/dashboard');

        } catch (\Exception $e) {
            $this->addError('registerEmail', 'حدث خطأ أثناء إنشاء الحساب. حاول مرة أخرى.');
        }
    }

    // Reset Form
    private function resetForm()
    {
        $this->reset([
            'email', 'password', 'remember',
            'name', 'registerEmail', 'phone', 'registerPassword',
            'companyName', 'documents', 'agreeTerms'
        ]);
        $this->resetValidation();
    }
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        
        return redirect('/');
    }
    public function render()
    {
        return view('livewire.front.partials.header');
    }
}