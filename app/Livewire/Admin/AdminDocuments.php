<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use App\Models\Organization;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class AdminDocuments extends Component
{
    use WithPagination, WithFileUploads;

    public $document_id;
    public $organization_id;
    public $type;
    public $file;
    public $existing_file_path;
    public $status = 'pending';
    public $meta = [];
    
    // Meta fields
    public $document_number;
    public $issue_date;
    public $expiry_date;
    public $issuing_authority;
    public $notes;
    
    // Modals
    public $showModal = false;
    public $showViewModal = false;
    public $showStatusModal = false;
    public $isEdit = false;
    
    // Filters
    public $search = '';
    public $filterType = '';
    public $filterStatus = '';
    public $filterOrganization = '';
    public $filterExpiring = false;
    
    public $viewDocument = null;
    public $statusDocument = null;
    public $rejection_reason = '';

    protected $paginationTheme = 'tailwind';

    // Document types
    public function getDocumentTypesProperty()
    {
        return [
            'commercial_register' => translate_inc('commercial_register'),
            'tax_card' => translate_inc('tax_card'),
            'vat_certificate' => translate_inc('vat_certificate'),
            'business_license' => translate_inc('business_license'),
            'insurance_policy' => translate_inc('insurance_policy'),
            'contract' => translate_inc('contract'),
            'invoice' => translate_inc('invoice'),
            'receipt' => translate_inc('receipt'),
            'certificate' => translate_inc('certificate'),
            'permit' => translate_inc('permit'),
            'identification' => translate_inc('identification'),
            'bank_statement' => translate_inc('bank_statement'),
            'financial_report' => translate_inc('financial_report'),
            'other' => translate_inc('other'),
        ];
    }

    protected function rules()
    {
        $rules = [
            'organization_id' => 'required|exists:organizations,id',
            'type' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'issuing_authority' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,verified,rejected',
        ];

        if (!$this->isEdit || $this->file) {
            $rules['file'] = 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,xlsx,xls|max:10240';
        }

        return $rules;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterOrganization()
    {
        $this->resetPage();
    }

    public function updatingFilterExpiring()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetFields();
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
        $this->resetValidation();
    }

    public function openViewModal($id)
    {
        $this->viewDocument = Document::with('organization')->findOrFail($id);
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->viewDocument = null;
    }

    public function openStatusModal($id)
    {
        $this->statusDocument = Document::with('organization')->findOrFail($id);
        $this->status = $this->statusDocument->status;
        $this->rejection_reason = '';
        $this->showStatusModal = true;
    }

    public function closeStatusModal()
    {
        $this->showStatusModal = false;
        $this->statusDocument = null;
        $this->rejection_reason = '';
    }

    public function resetFields()
    {
        $this->document_id = null;
        $this->organization_id = '';
        $this->type = '';
        $this->file = null;
        $this->existing_file_path = null;
        $this->status = 'pending';
        $this->document_number = '';
        $this->issue_date = '';
        $this->expiry_date = '';
        $this->issuing_authority = '';
        $this->notes = '';
    }

    public function store()
    {
        $this->validate();

        $meta = [
            'document_number' => $this->document_number,
            'issue_date' => $this->issue_date,
            'expiry_date' => $this->expiry_date,
            'issuing_authority' => $this->issuing_authority,
            'notes' => $this->notes,
            'file_size' => $this->file->getSize(),
            'file_extension' => $this->file->getClientOriginalExtension(),
            'original_name' => $this->file->getClientOriginalName(),
        ];

        $data = [
            'organization_id' => $this->organization_id,
            'type' => $this->type,
            'file_path' => $this->file->store('documents', 'public'),
            'status' => $this->status,
            'meta' => $meta,
        ];

        Document::create($data);

        session()->flash('message', translate_inc('document_added_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $document = Document::findOrFail($id);
        
        $this->document_id = $document->id;
        $this->organization_id = $document->organization_id;
        $this->type = $document->type;
        $this->existing_file_path = $document->file_path;
        $this->status = $document->status;
        
        $meta = is_array($document->meta) ? $document->meta : json_decode($document->meta, true);
        $this->document_number = $meta['document_number'] ?? '';
        $this->issue_date = $meta['issue_date'] ?? '';
        $this->expiry_date = $meta['expiry_date'] ?? '';
        $this->issuing_authority = $meta['issuing_authority'] ?? '';
        $this->notes = $meta['notes'] ?? '';
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $document = Document::findOrFail($this->document_id);
        
        $existingMeta = is_array($document->meta) ? $document->meta : json_decode($document->meta, true);
        
        $meta = [
            'document_number' => $this->document_number,
            'issue_date' => $this->issue_date,
            'expiry_date' => $this->expiry_date,
            'issuing_authority' => $this->issuing_authority,
            'notes' => $this->notes,
            'file_size' => $existingMeta['file_size'] ?? null,
            'file_extension' => $existingMeta['file_extension'] ?? null,
            'original_name' => $existingMeta['original_name'] ?? null,
        ];
        
        $data = [
            'organization_id' => $this->organization_id,
            'type' => $this->type,
            'status' => $this->status,
            'meta' => $meta,
        ];

        if ($this->file) {
            // Delete old file
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            
            $data['file_path'] = $this->file->store('documents', 'public');
            $meta['file_size'] = $this->file->getSize();
            $meta['file_extension'] = $this->file->getClientOriginalExtension();
            $meta['original_name'] = $this->file->getClientOriginalName();
            $data['meta'] = $meta;
        }

        $document->update($data);

        session()->flash('message', translate_inc('document_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        $document = Document::findOrFail($id);
        
        // Delete file
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        
        $document->delete();
        session()->flash('message', translate_inc('document_deleted_successfully'));
    }

    public function updateDocumentStatus()
    {
        $this->validate([
            'status' => 'required|in:pending,verified,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $document = Document::findOrFail($this->statusDocument->id);
        
        $meta = is_array($document->meta) ? $document->meta : json_decode($document->meta, true);
        
        if ($this->status === 'rejected') {
            $meta['rejection_reason'] = $this->rejection_reason;
            $meta['rejected_at'] = now()->toDateTimeString();
            $meta['rejected_by'] = auth()->user()->name;
        } elseif ($this->status === 'verified') {
            $meta['verified_at'] = now()->toDateTimeString();
            $meta['verified_by'] = auth()->user()->name;
            unset($meta['rejection_reason']);
        }
        
        $document->update([
            'status' => $this->status,
            'meta' => $meta,
        ]);
        
        $statusText = [
            'pending' => translate_inc('pending'),
            'verified' => translate_inc('verified'),
            'rejected' => translate_inc('rejected'),
        ];
        
        session()->flash('message', translate_inc('document_status_updated_to') . ': ' . $statusText[$this->status]);
        $this->closeStatusModal();
    }

    public function quickUpdateStatus($id, $status)
    {
        $document = Document::findOrFail($id);
        
        $meta = is_array($document->meta) ? $document->meta : json_decode($document->meta, true);
        
        if ($status === 'verified') {
            $meta['verified_at'] = now()->toDateTimeString();
            $meta['verified_by'] = auth()->user()->name;
            unset($meta['rejection_reason']);
        }
        
        $document->update([
            'status' => $status,
            'meta' => $meta,
        ]);
        
        $statusText = [
            'pending' => translate_inc('pending'),
            'verified' => translate_inc('verified'),
            'rejected' => translate_inc('rejected'),
        ];
        
        session()->flash('message', translate_inc('document_status_updated_to') . ': ' . $statusText[$status]);
    }

    public function downloadDocument($id)
    {
        $document = Document::findOrFail($id);
        
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path);
        }
        
        session()->flash('error', translate_inc('file_not_found'));
    }

    public function getStatistics()
    {
        $query = Document::query();
        
        return [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'verified' => (clone $query)->where('status', 'verified')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'expiring_soon' => (clone $query)->whereRaw("JSON_EXTRACT(meta, '$.expiry_date') IS NOT NULL")
                ->whereRaw("DATEDIFF(JSON_UNQUOTE(JSON_EXTRACT(meta, '$.expiry_date')), CURDATE()) BETWEEN 0 AND 30")
                ->count(),
            'expired' => (clone $query)->whereRaw("JSON_EXTRACT(meta, '$.expiry_date') IS NOT NULL")
                ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(meta, '$.expiry_date')) < CURDATE()")
                ->count(),
        ];
    }

    public function render()
    {
        $query = Document::with('organization')
            ->when($this->search, function($q) {
                $q->where(function($query) {
                    $query->where('type', 'like', '%' . $this->search . '%')
                          ->orWhereRaw("JSON_EXTRACT(meta, '$.document_number') LIKE ?", ['%' . $this->search . '%'])
                          ->orWhereRaw("JSON_EXTRACT(meta, '$.notes') LIKE ?", ['%' . $this->search . '%'])
                          ->orWhereHas('organization', function($q) {
                              $q->where('name', 'like', '%' . $this->search . '%');
                          });
                });
            })
            ->when($this->filterType, fn($q) => $q->where('type', $this->filterType))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterOrganization, fn($q) => $q->where('organization_id', $this->filterOrganization))
            ->when($this->filterExpiring, function($q) {
                $q->whereRaw("JSON_EXTRACT(meta, '$.expiry_date') IS NOT NULL")
                  ->whereRaw("DATEDIFF(JSON_UNQUOTE(JSON_EXTRACT(meta, '$.expiry_date')), CURDATE()) BETWEEN 0 AND 30");
            })
            ->latest();

        return view('livewire.admin.admin-documents', [
            'documents' => $query->paginate(12),
            'organizations' => Organization::all(),
            'statistics' => $this->getStatistics(),
        ])->layout('components.layouts.admin');
    }
}