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
    margin-bottom: 5px;
}

.page-subtitle{
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 25px;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 12px;
}

/* Header Actions */
.header-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header-left {
    flex: 1;
}

.header-right {
    display: flex;
    gap: 10px;
}

.btn-edit {
    background: #eab308;
    color: #ffffff;
    border: none;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: background 0.2s ease;
}

.btn-edit:hover {
    background: #ca8a04;
}

.btn-back {
    background: #f3f4f6;
    color: #374151;
    border: none;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: background 0.2s ease;
}

.btn-back:hover {
    background: #e5e7eb;
}

/* Profile Layout */
.profile-grid {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.profile-top-section {
    display: flex;
    flex-direction: row;
    gap: 30px;
    align-items: flex-start;
}

/* Avatar Circle */
.avatar-container {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: #eef2ff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 3px solid #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    flex-shrink: 0;
}

.avatar-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    font-size: 42px;
    font-weight: 700;
    color: #4f46e5;
    text-transform: uppercase;
}

/* Info Grid */
.info-grid {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-label {
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.info-value {
    font-size: 15px;
    font-weight: 500;
    color: #111827;
    word-break: break-word;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
}

.status-active {
    background: #dcfce7;
    color: #166534;
}

.status-inactive {
    background: #fee2e2;
    color: #991b1b;
}

/* Divider */
.profile-divider {
    margin: 20px 0;
    border-top: 1px solid #e5e7eb;
}

/* Full Width Sections */
.profile-section {
    width: 100%;
}

.section-title {
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 12px;
}

.classes-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.class-badge {
    background: #f3f4f6;
    color: #1f2937;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    border: 1px solid #e5e7eb;
}

.class-badge small {
    color: #6b7280;
    font-size: 11px;
    margin-left: 4px;
}

.address-text {
    background: #f9fafb;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    font-size: 14px;
    color: #1f2937;
    line-height: 1.6;
}

/* Error message for image */
.image-error {
    color: #ef4444;
    font-size: 11px;
    margin-top: 4px;
}

@media(max-width:768px){
    .profile-top-section {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
        width: 100%;
    }
    
    .header-actions {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .header-right {
        width: 100%;
        justify-content: flex-start;
    }
}
</style>

<div class="page-wrapper">

    <!-- Header with Actions -->
    <div class="header-actions">
        <div class="header-left">
            <div class="page-title">Student Profile</div>
            <div class="page-subtitle">Detailed information about the student</div>
        </div>
        
        <div class="header-right">
            <a href="{{ route('students.edit', $student->id) }}" class="btn-edit">
                ✏ Edit
            </a>
            <a href="{{ route('students.index') }}" class="btn-back">
                ← Back
            </a>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-grid">

        <!-- Top Section with Avatar and Basic Info -->
        <div class="profile-top-section">
            
            <!-- Avatar Circle -->
            <div class="avatar-container">
                @if($student->photo)
                    @php
                        // بررسی وجود فایل در مسیرهای مختلف
                        $imagePath = '';
                        $imageExists = false;
                        
                        // مسیرهای احتمالی برای ذخیره عکس
                        $possiblePaths = [
                            'storage/' . $student->photo,
                            'storage/photos/' . $student->photo,
                            'storage/students/' . $student->photo,
                            'uploads/' . $student->photo,
                            'images/' . $student->photo,
                            $student->photo
                        ];
                        
                        foreach($possiblePaths as $path) {
                            if(file_exists(public_path($path))) {
                                $imagePath = $path;
                                $imageExists = true;
                                break;
                            }
                        }
                    @endphp

                    @if($imageExists)
                        <img src="{{ asset($imagePath) }}" alt="{{ $student->name }}" class="avatar-image">
                    @else
                        <!-- اگر عکس وجود نداشت، placeholder نشان بده -->
                        <div class="avatar-placeholder">
                            {{ strtoupper(substr($student->name, 0, 1)) }}
                        </div>
                        <div class="image-error">عکس یافت نشد</div>
                    @endif
                @else
                    <div class="avatar-placeholder">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <!-- Basic Information Grid -->
            <div class="info-grid">
                <!-- Full Name -->
                <div class="info-item">
                    <span class="info-label">Full Name</span>
                    <span class="info-value">{{ $student->name }}</span>
                </div>

                <!-- Father Name -->
                <div class="info-item">
                    <span class="info-label">Father Name</span>
                    <span class="info-value">{{ $student->father_name ?? '—' }}</span>
                </div>

                <!-- Phone -->
                <div class="info-item">
                    <span class="info-label">Phone</span>
                    <span class="info-value">{{ $student->phone }}</span>
                </div>

                <!-- Email -->
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $student->email ?? '—' }}</span>
                </div>

                <!-- Gender -->
                <div class="info-item">
                    <span class="info-label">Gender</span>
                    <span class="info-value">{{ $student->gender ? ucfirst($student->gender) : '—' }}</span>
                </div>

                <!-- Date of Birth -->
                <div class="info-item">
                    <span class="info-label">Date of Birth</span>
                    <span class="info-value">{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : '—' }}</span>
                </div>

                <!-- Tazkira Number -->
                <div class="info-item">
                    <span class="info-label">Tazkira Number</span>
                    <span class="info-value">{{ $student->tazkira ?? '—' }}</span>
                </div>

                <!-- Status -->
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="status-badge {{ $student->status == 'active' ? 'status-active' : 'status-inactive' }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="profile-divider"></div>

        <!-- Classes Section -->
        <div class="profile-section">
            <div class="section-title">Enrolled Classes</div>
            @if($student->classes && $student->classes->count() > 0)
                <div class="classes-list">
                    @foreach($student->classes as $class)
                        <span class="class-badge">
                            {{ $class->name }} 
                            <small>({{ $class->teacher }})</small>
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 italic">No classes enrolled</p>
            @endif
        </div>

        <!-- Address Section -->
        <div class="profile-section">
            <div class="section-title">Address</div>
            @if($student->address)
                <div class="address-text">
                    {{ $student->address }}
                </div>
            @else
                <p class="text-gray-500 italic">No address provided</p>
            @endif
        </div>

    </div>
</div>

@endsection