<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\WalletTransaction;
use App\Models\UserPaymentMethod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Wallet extends Component
{
    use WithPagination;

    // Transaction properties
    public $amount;
    public $description;
    public $type = 'deposit';
    public $selectedPaymentMethodId;
    public $showDepositModal = false;
    public $showWithdrawalModal = false;
    public $selectedFilter = 'all';
    
    // Payment Method properties
    public $showPaymentMethodModal = false;
    public $editingPaymentMethodId = null;
    public $paymentMethod = [
        'method_type' => 'card',
        'provider_name' => '',
        'account_name' => '',
        'account_number' => '',
        'expiry_date' => '',
        'swift_code' => '',
        'iban' => '',
        'currency' => 'SAR',
        'is_default' => false,
        'country' => '',
        'extra_info' => '',
    ];

    // Transaction detail modal
    public $showTransactionDetailModal = false;
    public $selectedTransaction = null;

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'description' => 'nullable|string|max:255',
    ];

    protected $paymentMethodRules = [
        'paymentMethod.method_type' => 'required|string',
        'paymentMethod.provider_name' => 'nullable|string|max:255',
        'paymentMethod.account_name' => 'nullable|string|max:255',
        'paymentMethod.account_number' => 'nullable|string|max:255',
        'paymentMethod.expiry_date' => 'nullable|string|max:10',
        'paymentMethod.swift_code' => 'nullable|string|max:50',
        'paymentMethod.iban' => 'nullable|string|max:50',
        'paymentMethod.currency' => 'required|string|max:10',
        'paymentMethod.is_default' => 'boolean',
        'paymentMethod.country' => 'nullable|string|max:100',
        'paymentMethod.extra_info' => 'nullable|string',
    ];

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
    }

    // Transaction Methods
    public function deposit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $paymentMethod = $this->selectedPaymentMethodId 
                ? UserPaymentMethod::find($this->selectedPaymentMethodId)
                : null;

            WalletTransaction::create([
                'user_id' => $user->id,
                'amount' => $this->amount,
                'type' => 'deposit',
                'status' => 'pending',
                'info' => $paymentMethod ? $paymentMethod->method_type : 'wallet',
                'description' => $this->description ?? 'Wallet deposit request',
                'user_payment_method_id' => $this->selectedPaymentMethodId,
            ]);

            DB::commit();

            session()->flash('message', translate_inc('deposit_request_submitted'));
            $this->reset(['amount', 'description', 'showDepositModal', 'selectedPaymentMethodId']);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('deposit_failed'));
        }
    }

    public function withdrawal()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1|max:' . Auth::user()->wallet,
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            if ($user->wallet < $this->amount) {
                session()->flash('error', translate_inc('insufficient_balance'));
                return;
            }

            $paymentMethod = $this->selectedPaymentMethodId 
                ? UserPaymentMethod::find($this->selectedPaymentMethodId)
                : null;

            WalletTransaction::create([
                'user_id' => $user->id,
                'amount' => -$this->amount,
                'type' => 'withdrawal',
                'status' => 'pending',
                'info' => $paymentMethod ? $paymentMethod->method_type : 'wallet',
                'description' => $this->description ?? 'Wallet withdrawal request',
                'user_payment_method_id' => $this->selectedPaymentMethodId,
            ]);

            DB::commit();

            session()->flash('message', translate_inc('withdrawal_request_submitted'));
            $this->reset(['amount', 'description', 'showWithdrawalModal', 'selectedPaymentMethodId']);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('withdrawal_failed'));
        }
    }

    // Payment Method CRUD
    public function openPaymentMethodModal($id = null)
    {
        if ($id) {
            $this->editingPaymentMethodId = $id;
            $method = UserPaymentMethod::find($id);
            if ($method && $method->user_id === Auth::id()) {
                $this->paymentMethod = $method->only([
                    'method_type', 'provider_name', 'account_name', 'account_number',
                    'expiry_date', 'swift_code', 'iban', 'currency', 'is_default',
                    'country', 'extra_info'
                ]);
            }
        } else {
            $this->editingPaymentMethodId = null;
            $this->paymentMethod = [
                'method_type' => 'card',
                'provider_name' => '',
                'account_name' => '',
                'account_number' => '',
                'expiry_date' => '',
                'swift_code' => '',
                'iban' => '',
                'currency' => 'SAR',
                'is_default' => false,
                'country' => '',
                'extra_info' => '',
            ];
        }
        $this->showPaymentMethodModal = true;
    }

    public function savePaymentMethod()
    {
        $this->validate($this->paymentMethodRules);

        try {
            DB::beginTransaction();

            $data = $this->paymentMethod;
            $data['user_id'] = Auth::id();

            if ($this->editingPaymentMethodId) {
                $method = UserPaymentMethod::find($this->editingPaymentMethodId);
                if ($method && $method->user_id === Auth::id()) {
                    $method->update($data);
                    if ($data['is_default']) {
                        $method->setAsDefault();
                    }
                }
            } else {
                $method = UserPaymentMethod::create($data);
                if ($data['is_default']) {
                    $method->setAsDefault();
                }
            }

            DB::commit();

            session()->flash('message', translate_inc('payment_method_saved'));
            $this->reset(['showPaymentMethodModal', 'editingPaymentMethodId', 'paymentMethod']);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
    }

    public function deletePaymentMethod($id)
    {
        try {
            $method = UserPaymentMethod::find($id);
            if ($method && $method->user_id === Auth::id()) {
                $method->delete();
                session()->flash('message', translate_inc('payment_method_deleted'));
            }
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('failed_to_delete_payment_method'));
        }
    }

    public function setDefaultPaymentMethod($id)
    {
        try {
            $method = UserPaymentMethod::find($id);
            if ($method && $method->user_id === Auth::id()) {
                $method->setAsDefault();
                session()->flash('message', translate_inc('default_payment_method_updated'));
            }
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('failed_to_update_default'));
        }
    }

    // Transaction Detail
    public function showTransactionDetail($id)
    {
        $transaction = WalletTransaction::with(['user', 'paymentMethod'])
            ->find($id);
            
        if ($transaction && $transaction->user_id === Auth::id()) {
            $this->selectedTransaction = $transaction;
            $this->showTransactionDetailModal = true;
        }
    }

    public function closeTransactionDetail()
    {
        $this->showTransactionDetailModal = false;
        $this->selectedTransaction = null;
    }

    // Properties
    public function getTransactionsProperty()
    {
        $query = WalletTransaction::with('paymentMethod')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc');

        if ($this->selectedFilter !== 'all') {
            $query->where('type', $this->selectedFilter);
        }

        return $query->paginate(10);
    }

    public function getPaymentMethodsProperty()
    {
        return UserPaymentMethod::where('user_id', Auth::id())
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserProperty()
    {
        return Auth::user();
    }

    public function render()
    {
        return view('livewire.customer.wallet', [
            'transactions' => $this->transactions,
            'paymentMethods' => $this->paymentMethods,
            'user' => $this->user,
            'balance' => $this->user->wallet ?? 0,
        ])
                             ->layout('components.layouts.customer');

    }
}