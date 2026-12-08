<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


class EmployeeController extends Controller
{

    public function index()
{
    $pageTitle = 'Employee List';

    return view('employee.index', compact('pageTitle'));
}

public function getData(Request $request)
{
    $employees = Employee::with('position');

    if ($request->ajax()) {
        return datatables()->of($employees)
            ->addIndexColumn()
            ->addColumn('actions', function ($employee) {
                return view('employee.actions', compact('employee'));
            })
            ->toJson();
    }
}

    public function create()
{
    $pageTitle = 'Create Employee';

    // ELOQUENT
    $positions = Position::all();

    return view('employee.create', compact('pageTitle', 'positions'));
}

   public function store(Request $request)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Get File
    $file = $request->file('cv');

    if ($file != null) {
        $originalFilename = $file->getClientOriginalName();
        $encryptedFilename = $file->hashName();

        // Store File di disk local: storage/app/private/files
        $file->store('files');
    }

    // ELOQUENT
    $employee = New Employee;
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    if ($file != null) {
        $employee->original_filename = $originalFilename;
        $employee->encrypted_filename = $encryptedFilename;
    }

    $employee->save();

    // store()
$employee->save();

Alert::success('Added Successfully', 'Employee Data Added Successfully.');

return redirect()->route('employees.index');

// update()
$employee->save();

Alert::success('Changed Successfully', 'Employee Data Changed Successfully.');

return redirect()->route('employees.index');

// destroy()
Employee::find($id)->delete();

Alert::success('Deleted Successfully', 'Employee Data Deleted Successfully.');

    return redirect()->route('employees.index');
}

    public function show(string $id)
{
    $pageTitle = 'Employee Detail';

    // ELOQUENT
    $employee = Employee::find($id);

    return view('employee.show', compact('pageTitle', 'employee'));
}

    public function edit(string $id)
{
    $pageTitle = 'Edit Employee';

    // ELOQUENT
    $positions = Position::all();
    $employee = Employee::find($id);

    return view('employee.edit', compact('pageTitle', 'positions', 'employee'));
}

    public function update(Request $request, string $id)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ELOQUENT
    $employee = Employee::findOrFail($id);
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    $file = $request->file('cv');

    if ($file != null) {
        // Hapus CV lama
        if ($employee->encrypted_filename != null) {
            Storage::delete('files/'.$employee->encrypted_filename);
        }

        // Simpan CV baru
        $employee->original_filename = $file->getClientOriginalName();
        $employee->encrypted_filename = $file->hashName();
        $file->store('files');
    }

    $employee->save();

    return redirect()->route('employees.index');
}

    public function destroy(string $id)
{
    // ELOQUENT
    $employee = Employee::findOrFail($id);

    // Hapus file CV jika ada
    if ($employee->encrypted_filename != null) {
        Storage::delete('files/'.$employee->encrypted_filename);
    }

    $employee->delete();

    return redirect()->route('employees.index');
}

public function downloadFile($employeeId)
{
    $employee = Employee::findOrFail($employeeId);

    if ($employee->encrypted_filename == null) {
        abort(404);
    }

    $encryptedFilename = 'files/'.$employee->encrypted_filename;
    $downloadFilename = Str::lower(
        $employee->firstname.'_'.$employee->lastname.'_cv.pdf');

    if (Storage::exists($encryptedFilename)) {
        return Storage::download($encryptedFilename, $downloadFilename);
    }

    abort(404);
}

public function exportExcel()
{
    return Excel::download(new EmployeesExport, 'employees.xlsx');
}

public function exportPdf()
{
    $employees = Employee::all();

    $pdf = Pdf::loadView('employee.export_pdf', compact('employees'));

    return $pdf->download('employees.pdf');
}

}
