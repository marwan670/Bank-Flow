<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المستخدم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">تعديل المستخدم</h2>

    <form action="{{ route('users.update',$user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- صورة المستخدم واسم وإيميل -->
        <div class="d-flex align-items-center mb-4">
            <div class="me-3 text-center">
                @if($user->image)
                    <img src="{{ asset('storage/' . $user->image) }}" 
                         class="rounded-circle overflow-hidden shadow-sm" 
                         style="width:130px; height:130px; object-fit:cover;" 
                         alt="صورة المستخدم">
                @else
                    <img src="https://via.placeholder.com/80" 
                         class="rounded-circle shadow-sm" 
                         alt="لا يوجد صورة">
                @endif
            </div>
            <div>
                <div class="mb-2">
                    <label for="name" class="form-label">الاسم</label>
                    <input type="text" value="{{ old('name', $user->name) }}" class="form-control" id="name" name="name" required>
                </div>
                <div>
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" value="{{ old('email', $user->email) }}" class="form-control" id="email" name="email" required>
                </div>
            </div>
        </div>

        <!-- باقي الحقول -->
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" value="" class="form-control" id="password" name="password" placeholder="اتركها فارغة إذا لم تريد التغيير">
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">تغيير الصورة</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
        </div>

        <div class="mb-3">
            <label for="bank_id" class="form-label">البنك</label>
            <select class="form-select" id="bank_id" name="bank_id" required>
                <option value="">اختر البنك</option>
                @foreach($banks as $bank)
                    <option value="{{ $bank->id }}" {{ old('bank_id', $user->bank_id) == $bank->id ? 'selected' : '' }}>
                        {{ $bank->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">تعديل المستخدم</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
