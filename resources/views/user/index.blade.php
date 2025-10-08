<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المستخدمين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="text-center">
<div class="container mt-5">
    <h2 class="mb-4">قائمة المستخدمين</h2>

    <a href="users">without Trashed</a>
    <a href="users?trashed=yes">with Trashed</a>
    <!-- رسالة النجاح -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>البنك</th>
                <td>created_at</td>
                <td>update_at</td>
                <td>deleted_at</td>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody >
            @forelse($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex flex-column align-items-center">
                            @if($user->image)
                                <img src="{{ asset('storage/' . $user->image) }}" 
                                    class="img-thumbnail shadow-sm mb-2" 
                                    style="width:50px; height:50px; object-fit:cover;"
                                    alt="صورة المستخدم">
                            @else
                                <img src="https://via.placeholder.com/80" 
                                    class="img-thumbnail shadow-sm mb-2" 
                                    alt="لا يوجد صورة">
                            @endif
                        </div>
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->bank->name ?? '-' }}</td>
                    <td>{{ $user->created_at }}</td>
                    <td>{{ $user->updated_at }}</td>
                    <td>{{ $user->deleted_at }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                        <form action="{{ route('users.forceDelete', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">force Delete</button>
                        </form>
                        <form action="{{ route('users.restore', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('هل أنت متأكد من اعادة؟')">Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">لا يوجد مستخدمين حتى الآن.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
