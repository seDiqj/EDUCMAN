@extends('layouts.app')

@section('content')

<!-- ===== Styles ===== -->
<style>
.page-wrapper{
    max-width: 900px;
    margin: 40px auto;
    background: #ffffff;
    padding: 35px 40px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    font-family: 'Segoe UI', system-ui, sans-serif;
}

.page-title{
    font-size: 22px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 25px;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 12px;
}

.form-grid{
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 18px;
}

.form-group{
    display: flex;
    flex-direction: column;
}

.form-group.full{
    grid-column: 1 / 3;
}

.form-group label{
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}

.form-group input,
.form-group select{
    padding: 11px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
    color: #111827;
    transition: all 0.2s ease;
    width: 100%;
    box-sizing: border-box;
}

.form-group small{
    color:red;
    margin-top:4px;
}

.form-group input:focus,
.form-group select:focus{
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
}

/* استایل برای پیش‌نمایش عکس */
.image-preview-container {
    margin-top: 10px;
    width: 150px;
    height: 150px;
    border-radius: 8px;
    border: 2px dashed #d1d5db;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f9fafb;
    position: relative;
}

.image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
}

.image-preview.active {
    display: block;
}

.image-preview-placeholder {
    color: #9ca3af;
    font-size: 12px;
    text-align: center;
    padding: 10px;
}

.current-image {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(0,0,0,0.6);
    color: white;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 4px;
    z-index: 1;
}

.form-actions{
    margin-top: 25px;
    display: flex;
    justify-content: flex-end;
}

.submit-btn{
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 10px 26px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.submit-btn:hover{
    background: #1d4ed8;
}

@media(max-width:768px){
    .form-grid{
        grid-template-columns: 1fr;
    }
    .form-group.full{
        grid-column: 1 / 2;
    }
}

/* ===== Choices.js custom styling ===== */
.choices__inner{
    min-height: 45px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    font-size: 14px;
    padding: 5px 8px;
    box-shadow: none;
}

.choices__list--multiple .choices__item{
    background-color: #2563eb;
    color: #fff;
    border-radius: 3px;
    padding: 4px 8px;
    margin-right: 4px;
    margin-bottom: 4px;
    font-size: 13px;
}

.choices__list--dropdown{
    border: 1px solid #d1d5db;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    border-radius: 6px;
}

.choices__list--dropdown .choices__item--selectable:hover{
    background-color: #f3f4f6;
}

.choices__input{
    min-width: 180px;
    padding: 6px;
}
</style>

<!-- ===== Choices.js CSS ===== -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>

<div class="page-wrapper">

    <div class="page-title">Edit Student</div>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded" style="margin-bottom: 20px;">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <!-- Full Name -->
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}">
                @error('name') <small>{{ $message }}</small> @enderror
            </div>

            <!-- Father Name -->
            <div class="form-group">
                <label>Father Name</label>
                <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}">
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label>Phone *</label>
                <input type="text" name="phone" value="{{ old('phone', $student->phone) }}">
                @error('phone') <small>{{ $message }}</small> @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}">
                @error('email') <small>{{ $message }}</small> @enderror
            </div>

            <!-- Gender -->
            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select</option>
                    <option value="male" {{ old('gender', $student->gender)=='male'?'selected':'' }}>Male</option>
                    <option value="female" {{ old('gender', $student->gender)=='female'?'selected':'' }}>Female</option>
                </select>
            </div>

            <!-- Date of Birth -->
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" value="{{ old('dob', $student->dob) }}">
            </div>

            <!-- Tazkira Number -->
            <div class="form-group">
                <label>Tazkira Number</label>
                <input type="text" name="tazkira" value="{{ old('tazkira', $student->tazkira) }}">
            </div>

            <!-- Status -->
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active" {{ old('status', $student->status)=='active'?'selected':'' }}>Active</option>
                    <option value="inactive" {{ old('status', $student->status)=='inactive'?'selected':'' }}>Inactive</option>
                </select>
            </div>

            <!-- Photo with preview -->
            <div class="form-group full">
                <label>Photo</label>
                <input type="file" name="photo" id="photoInput" accept="image/*">
                
                <!-- Image Preview Container -->
                <div class="image-preview-container">
                    @if($student->photo)
                        <div class="current-image">Current</div>
                        <!-- نمایش عکس فعلی -->
                        <img src="{{ asset('storage/' . $student->photo) }}" 
                             alt="Current photo" 
                             class="image-preview active"
                             id="currentPhoto"
                             onerror="this.style.display='none'; document.getElementById('imagePlaceholder').style.display='block'; this.parentElement.querySelector('.current-image').style.display='none';">
                    @endif
                    
                    <!-- پیش‌نمایش برای عکس جدید -->
                    <img id="imagePreview" class="image-preview" src="#" alt="New image preview">
                    
                    <!-- placeholder -->
                    <div id="imagePlaceholder" class="image-preview-placeholder" @if($student->photo) style="display:none;" @endif>
                        @if($student->photo)
                            Current image exists
                        @else
                            No image selected
                        @endif
                    </div>
                </div>
                
                @error('photo') <small>{{ $message }}</small> @enderror
            </div>

            <!-- Classes -->
            <div class="form-group full">
                <label>Select Classes *</label>
                <select name="class_rooms[]" id="classSelect" multiple>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ (collect(old('class_rooms', $student->classes->pluck('id')->toArray()))->contains($class->id)) ? 'selected' : '' }}>
                            {{ $class->name }} ({{ $class->teacher }})
                        </option>
                    @endforeach
                </select>
                @error('class_rooms') <small>{{ $message }}</small> @enderror
            </div>

            <!-- Address -->
            <div class="form-group full">
                <label>Address</label>
                <input type="text" name="address" value="{{ old('address', $student->address) }}">
            </div>

        </div>

        <div class="form-actions">
            <button class="submit-btn">Update Student</button>
        </div>

    </form>
</div>

<!-- ===== Choices.js JS ===== -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Choices.js initialization
    const classSelect = document.getElementById('classSelect');
    const choices = new Choices(classSelect, {
        removeItemButton: true,
        placeholderValue: 'Select Classes *',
        searchPlaceholderValue: 'Search classes',
        shouldSort: false
    });

    // Image preview functionality
    const photoInput = document.getElementById('photoInput');
    const imagePreview = document.getElementById('imagePreview');
    const imagePlaceholder = document.getElementById('imagePlaceholder');
    const currentPhoto = document.getElementById('currentPhoto');

    if (photoInput) {
        photoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    // Hide current photo if exists
                    if (currentPhoto) {
                        currentPhoto.style.display = 'none';
                    }
                    
                    // Show the new image preview
                    imagePreview.src = e.target.result;
                    imagePreview.classList.add('active');
                    imagePlaceholder.style.display = 'none';
                }
                
                reader.readAsDataURL(this.files[0]);
            } else {
                // Reset preview if no file selected
                imagePreview.src = '#';
                imagePreview.classList.remove('active');
                
                // Show current photo again if exists
                if (currentPhoto) {
                    currentPhoto.style.display = 'block';
                    imagePlaceholder.style.display = 'none';
                } else {
                    imagePlaceholder.style.display = 'block';
                }
            }
        });
    }
});
</script>

@endsection