<?php

namespace App\Livewire\Employee;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Documents extends Component
{
    use WithPagination, WithFileUploads;

    public $document_id;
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
    
    public $showModal = false;
    public $showViewModal = false;
    public $isEdit = false;
    public $search = '';
    public $filterType = '';
    public $filterStatus = '';
    
    public $viewDocument = null;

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
            'type' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'issuing_authority' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ];

        if (!$this->isEdit || $this->file) {
            $rules['file'] = 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,xlsx,xls|max:10240';
        }

        return $rules;
    }

    protected function messages()
    {
        return [
            'type.required' => translate_inc('validation_document_type_required'),
            'file.required' => translate_inc('validation_file_required'),
            'file.mimes' => translate_inc('validation_file_mimes'),
            'file.max' => translate_inc('validation_file_max'),
            'expiry_date.after' => translate_inc('validation_expiry_date_after'),
        ];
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
        $document = Document::findOrFail($id);
        $this->viewDocument = $document;
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->viewDocument = null;
    }

    public function resetFields()
    {
        $this->document_id = null;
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

        $organizationId = auth()->user()->organizations()->first()->id;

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
            'organization_id' => $organizationId,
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

    public function updateStatus($id, $status)
    {
        $document = Document::findOrFail($id);
        $document->update(['status' => $status]);
        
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

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $documents = Document::where('organization_id', $organizationId)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('type', 'like', '%' . $this->search . '%')
                      ->orWhereRaw("JSON_EXTRACT(meta, '$.document_number') LIKE ?", ['%' . $this->search . '%'])
                      ->orWhereRaw("JSON_EXTRACT(meta, '$.notes') LIKE ?", ['%' . $this->search . '%']);
                });
            })
            ->when($this->filterType, function($query) {
                $query->where('type', $this->filterType);
            })
            ->when($this->filterStatus, function($query) {
                $query->where('status', $this->filterStatus);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.employee.documents', [
            'documents' => $documents,
        ])->layout('components.layouts.employee');
    }
}