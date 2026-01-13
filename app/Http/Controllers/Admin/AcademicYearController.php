<?php

namespace App\Http\Controllers\Admin;

use App\Models\AcademicYear;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAcademicYearRequest;
use App\Http\Requests\UpdateAcademicYearRequest;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $academicYears = AcademicYear::orderBy('id', 'asc')->get();
        return view('admin.academic_years.index', compact('academicYears'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.academic_years.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAcademicYearRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAcademicYearRequest $request)
    {
        $this->authorize('create', AcademicYear::class);
        $request->validate([

            'name' => 'required|string|max:255',
            'semester' => 'required|string|in:First Semester,Second Semester,Summer',
        ]);

        $exists = AcademicYear::where('name', $request->name)
            ->where('semester', $request->semester)
            ->exists();
        if ($exists) {
            return back()->withErrors(['name' => 'This academic year and semester combination already exists.'])->withInput();
        }
        AcademicYear::create($request->all());
        return redirect()->route('admin.academic_years.index')->with('success', 'Academic Year created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AcademicYear  $academicYear
     * @return \Illuminate\Http\Response
     */
    public function show(AcademicYear $academicYear)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AcademicYear  $academicYear
     * @return \Illuminate\Http\Response
     */
    public function edit(AcademicYear $academicYear)
    {
        return view('admin.academic_years.edit', compact('academicYear'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAcademicYearRequest  $request
     * @param  \App\Models\AcademicYear  $academicYear
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'semester' => 'required|string|in:First Semester,Second Semester,Summer',
        ]);

        $exists = AcademicYear::where('name', $request->name)
            ->where('semester', $request->semester)
            ->where('id', '!=', $academicYear->id)
            ->exists();
        if ($exists) {
            return back()->withErrors(['name' => 'This academic year and semester combination already exists.'])->withInput();
        }
        $academicYear->update($request->all());
        return redirect()->route('admin.academic_years.index')->with('success', 'Academic Year updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AcademicYear  $academicYear
     * @return \Illuminate\Http\Response
     */
    public function destroy(AcademicYear $academicYear)
    {

        $academicYear->delete();
        return redirect()->route('admin.academic_years.index')->with('success', 'Academic Year deleted successfully.');
    }
}
