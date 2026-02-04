@extends('layouts.admin')

@section('content')
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Fees Structure</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('fees-structure.index') }}">View Fees Structure</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="">Edit Fees Structure</a>
                </li>
            </ul>
        </div>


        <div class="page-category">
            <div class="container">
                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="card-title">Edit Fees Structure</h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('fees-structure.update', $feesStructure->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <!-- Class Type Dropdown -->
                                <div class="mb-3">
                                    <label for="class_type" class="col-form-label">Class Type (வகுப்பு / வாரம்)<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('class_type') is-invalid @enderror" name="class_type">
                                        <option value="">Select Class Type</option>
                                        <option value="1 வகுப்பு / வாரம்"
                                            {{ old('class_type', $feesStructure->class_type ?? '') == '1 வகுப்பு / வாரம்' ? 'selected' : '' }}>
                                            1 வகுப்பு / வாரம்</option>
                                        <option value="2 வகுப்புகள் / வாரம்"
                                            {{ old('class_type', $feesStructure->class_type ?? '') == '2 வகுப்புகள் / வாரம்' ? 'selected' : '' }}>
                                            2 வகுப்புகள் / வாரம்</option>
                                        <option value="3 வகுப்புகள் / வாரம்"
                                            {{ old('class_type', $feesStructure->class_type ?? '') == '3 வகுப்புகள் / வாரம்' ? 'selected' : '' }}>
                                            3 வகுப்புகள் / வாரம்</option>
                                    </select>
                                    @error('class_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Student Type Dropdown -->
                                <div class="mb-3">
                                    <label for="stud_type" class="col-form-label">Student Type (மாணவர்கள் / வீடு)<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('stud_type') is-invalid @enderror" name="stud_type">
                                        <option value="">Select Student Type</option>
                                        <option value="1 மாணவர் / வீடு"
                                            {{ old('stud_type', $feesStructure->stud_type ?? '') == '1 மாணவர் / வீடு' ? 'selected' : '' }}>
                                            1 மாணவர் / வீடு</option>
                                        <option value="2 மாணவர்கள் / வீடு"
                                            {{ old('stud_type', $feesStructure->stud_type ?? '') == '2 மாணவர்கள் / வீடு' ? 'selected' : '' }}>
                                            2 மாணவர்கள் / வீடு</option>
                                        <option value="3 மாணவர்கள் / வீடு"
                                            {{ old('stud_type', $feesStructure->stud_type ?? '') == '3 மாணவர்கள் / வீடு' ? 'selected' : '' }}>
                                            3 மாணவர்கள் / வீடு</option>
                                    </select>
                                    @error('stud_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Duration Dropdown -->
                               <div class="mb-3 col-md-4">
                                    <label for="duration" class="col-form-label">Duration<span
                                            class="text-danger">*</span></label>

                                    @php
                                        $durationOptions = [
                                            '30' => '30 minutes',
                                            '60' => '1 hour',
                                            '90' => '1 hour 30 minutes',
                                            '120' => '2 hours',
                                        ];
                                    @endphp

                                    <select class="form-select @error('duration') is-invalid @enderror" id="duration"
                                        name="duration">
                                        <option value="">Select Duration</option>

                                        @foreach ($durationOptions as $value => $text)
                                            <option value="{{ $value }}" 
                                                {{ old('duration', $feesStructure->duration) == $value ? 'selected' : '' }}>
                                                {{ $text }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('duration')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- USD Amount Input -->
                                <div class="mb-3">
                                    <label for="m_usd" class="col-form-label">USD Amount<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('m_usd') is-invalid @enderror"
                                        name="m_usd" value="{{ old('m_usd', $feesStructure->m_usd ?? '') }}">
                                    @error('m_usd')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- INR Amount Input -->
                                <div class="mb-3">
                                    <label for="m_inr" class="col-form-label">INR Amount<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('m_inr') is-invalid @enderror"
                                        name="m_inr" value="{{ old('m_inr', $feesStructure->m_inr ?? '') }}">
                                    @error('m_inr')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="mb-3 text-end">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
