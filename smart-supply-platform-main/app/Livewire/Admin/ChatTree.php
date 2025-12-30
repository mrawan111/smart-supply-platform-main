<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Tree;
use App\Models\TreeOption;
use Livewire\WithPagination;

class ChatTree extends Component
{
    use WithPagination;

    public $perPage = 10;
    
    // Modal states
    public $showQuestionModal = false;
    public $showOptionModal = false;
    public $showDeleteModal = false;
    
    // Question fields
    public $editingTreeId = null;
    public $question_ar = '';
    public $question_en = '';
    public $type = 'choice';
    public $is_first = false;
    public $parentTreeId = null;
    
    // Option fields
    public $editingOptionId = null;
    public $selectedTreeForOption = null;
    public $option_ar = '';
    public $option_en = '';
    public $next_tree_id = null;
    
    // Delete
    public $deleteType = null;
    public $deleteId = null;
    
    protected $rules = [
        'question_ar' => 'required|string|max:500',
        'question_en' => 'required|string|max:500',
        'type' => 'required|in:choice,text,number',
        'is_first' => 'boolean',
    ];
    
    protected $optionRules = [
        'option_ar' => 'required|string|max:255',
        'option_en' => 'required|string|max:255',
        'next_tree_id' => 'nullable|exists:trees,id',
    ];

    public function render()
    {
        // Get all trees for dropdowns and tree visualization (non-paginated)
        $allTrees = Tree::with('options')->get();
        
        // Get root trees for main display (non-paginated since they're typically few)
        $rootTrees = Tree::with('options')->where('is_first', true)->get();
        
        // Get paginated trees for the "View All Questions" section
        // $allTrees = Tree::with('options')->paginate($this->perPage);
        $paginatedTrees = Tree::with('options')->paginate($this->perPage);
        
        return view('livewire.admin.chat-tree', [
            'trees' => $allTrees,           // For dropdowns and tree structure
            'rootTrees' => $rootTrees,      // For main tree display
            'paginatedTrees' => $paginatedTrees  // For paginated list
        ])->layout('components.layouts.admin');
    }

    // ===== QUESTION METHODS =====
    
    public function addRootQuestion()
    {
        $this->resetQuestionFields();
        $this->is_first = true;
        $this->showQuestionModal = true;
    }

    public function addChildQuestion($parentTreeId)
    {
        $this->resetQuestionFields();
        $this->parentTreeId = $parentTreeId;
        $this->showQuestionModal = true;
    }

    public function editQuestion($treeId)
    {
        $tree = Tree::findOrFail($treeId);
        $this->editingTreeId = $tree->id;
        $this->question_ar = $tree->question_ar;
        $this->question_en = $tree->question_en;
        $this->type = $tree->type;
        $this->is_first = $tree->is_first;
        $this->showQuestionModal = true;
    }

    public function saveQuestion()
    {
        $this->validate();

        if ($this->editingTreeId) {
            $tree = Tree::findOrFail($this->editingTreeId);
            $tree->update([
                'question_ar' => $this->question_ar,
                'question_en' => $this->question_en,
                'type' => $this->type,
                'is_first' => $this->is_first,
            ]);
            session()->flash('message', translate_inc('question_updated_success'));
        } else {
            $tree = Tree::create([
                'question_ar' => $this->question_ar,
                'question_en' => $this->question_en,
                'type' => $this->type,
                'is_first' => $this->is_first,
            ]);
            
            if ($this->parentTreeId) {
                $this->next_tree_id = $tree->id;
                $this->parentTreeId = null;
            }
            
            session()->flash('message', translate_inc('question_created_success'));
        }

        $this->closeQuestionModal();
    }

    public function deleteQuestion($treeId)
    {
        $this->deleteType = 'tree';
        $this->deleteId = $treeId;
        $this->showDeleteModal = true;
    }

    public function closeQuestionModal()
    {
        $this->showQuestionModal = false;
        $this->resetQuestionFields();
        $this->resetValidation();
    }

    private function resetQuestionFields()
    {
        $this->editingTreeId = null;
        $this->question_ar = '';
        $this->question_en = '';
        $this->type = 'choice';
        $this->is_first = false;
        $this->parentTreeId = null;
    }

    // ===== OPTION METHODS =====
    
    public function addOption($treeId)
    {
        $this->resetOptionFields();
        $this->selectedTreeForOption = $treeId;
        $this->showOptionModal = true;
    }

    public function editOption($optionId)
    {
        $option = TreeOption::findOrFail($optionId);
        $this->editingOptionId = $option->id;
        $this->selectedTreeForOption = $option->tree_id;
        $this->option_ar = $option->option_ar;
        $this->option_en = $option->option_en;
        $this->next_tree_id = $option->next_tree_id;
        $this->showOptionModal = true;
    }

    public function saveOption()
    {
        $this->validate($this->optionRules);

        if ($this->editingOptionId) {
            $option = TreeOption::findOrFail($this->editingOptionId);
            $option->update([
                'option_ar' => $this->option_ar,
                'option_en' => $this->option_en,
                'next_tree_id' => $this->next_tree_id,
            ]);
            session()->flash('message', translate_inc('option_updated_success'));
        } else {
            TreeOption::create([
                'tree_id' => $this->selectedTreeForOption,
                'option_ar' => $this->option_ar,
                'option_en' => $this->option_en,
                'next_tree_id' => $this->next_tree_id,
            ]);
            session()->flash('message', translate_inc('option_created_success'));
        }

        $this->closeOptionModal();
    }

    public function createNewQuestionForOption()
    {
        $this->parentTreeId = $this->selectedTreeForOption;
        $this->closeOptionModal();
        $this->showQuestionModal = true;
    }

    public function deleteOption($optionId)
    {
        $this->deleteType = 'option';
        $this->deleteId = $optionId;
        $this->showDeleteModal = true;
    }

    public function closeOptionModal()
    {
        $this->showOptionModal = false;
        $this->resetOptionFields();
        $this->resetValidation();
    }

    private function resetOptionFields()
    {
        $this->editingOptionId = null;
        $this->selectedTreeForOption = null;
        $this->option_ar = '';
        $this->option_en = '';
        $this->next_tree_id = null;
    }

    // ===== DELETE METHODS =====
    
    public function confirmDelete()
    {
        if ($this->deleteType === 'tree') {
            Tree::findOrFail($this->deleteId)->delete();
            session()->flash('message', translate_inc('question_deleted_success'));
        } elseif ($this->deleteType === 'option') {
            TreeOption::findOrFail($this->deleteId)->delete();
            session()->flash('message', translate_inc('option_deleted_success'));
        }

        $this->showDeleteModal = false;
        $this->deleteType = null;
        $this->deleteId = null;
    }
}