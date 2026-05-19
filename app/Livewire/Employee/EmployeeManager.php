<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use App\Models\Employee;

class EmployeeManager extends Component
{
    public ?int $employee_id = null;
    public bool $isEditMode = false;
    public string $nik ='';
    public string $name = '';
    public string $phone = '';
    public string $position ='';
    public string $search = '';

    public function store(){
        $this->validate([
            'nik' => 'required|unique:employees,nik,' . $this->employee_id,
            'name' => 'required|min:3',
            'phone' => 'required',
            'position' => 'required|min:3',
        ],[
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah digunakan oleh karyawan lain.',
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'phone.required' => 'No. Telepon wajib diisi.',
            'position.required' => 'Jabatan wajib diisi.',
            'position.min' => 'Jabatan minimal 3 karakter.',
        ]);

        Employee::updateOrCreate(
            ['id' => $this->employee_id],
            [
                'nik' => $this->nik,
                'name' => $this->name,
                'phone' => $this->phone,
                'position' => $this->position,
            ]
        );

        session()->flash('success',
            $this->isEditMode 
            ? 'Data karyawan berhasil diperbarui.' 
            : 'Data karyawan berhasil ditambahkan.'
        );

        $this->resetForm();
    }

    public function edit(int $id)
    {
        $emp = Employee::findOrFail($id);
        $this->employee_id = $emp->id;
        $this->nik         = $emp->nik;
        $this->name        = $emp->name;
        $this->phone       = $emp->phone;
        $this->position    = $emp->position;
        $this->isEditMode  = true;
    }

    public function delete(int $id)
    {
        Employee::findOrFail($id)->delete();
        session()->flash('success', 'Karyawan berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['employee_id', 'nik', 'name', 'phone', 'position', 'isEditMode']);
        $this->resetValidation();
    }

    public function render()
    {
        $query = Employee::orderBy('id', 'desc');
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('nik', 'like', '%'.$this->search.'%')
                  ->orWhere('position', 'like', '%'.$this->search.'%');
            });
        }
        return view('livewire.employee.employee-manager', [
            'employees' => $query->get(),
        ])->layout('layouts.app');
    }
}