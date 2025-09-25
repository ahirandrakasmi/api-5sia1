<?php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException as ValidationException;

//defaul endpoint API: http://api-5sia1.test/api

//route ambil semua data user
//metho: GET
Route::get('/users', function () {
    //panggil semua data dan simpan dalam variabel $users
   $users= User::all();
   //convert ke dalam format JSON
   $json_users = json_encode($users);
    //berikan data (response) json ke aplikasi yang meminta (request)
    return $json_users;  
});

//route cari user berdasarkan id
//method: GET
Route::get('/find', function(Request $request){
    //cari berdasarkan string nama
    $user = User::find($request->id);
    // dd($user); //dump and die
    return json_encode($user);
});

//route cari user berdasarkan kemiripan nama atau email
//method: GET
Route::get('/search', function(Request $request){
    //cari user berdasarkan string nama
    $users = User::where('name', 'like', '%'.$request->nama. '%')
    ->orwhere('email','like','%'.$request->nama.'%')
    ->get();
    //SELECT * FROM users WHERE name LIKE '%nama%' OR email LIKE '%nama%'
    return json_encode($users);
    
});

//register user baru
//Parameterf name, email, phone, password
//password harus di hash sebelum disimpan ke tabel

Route::post('/register', function(Request $request){
   try{
           //validasi data
     $validated = $request->validate([
        'nama'      => 'required|string|max:255',
        'surel'     => 'required|string|email|max:255|unique:users,email',
        'telpon'    => 'required|string|max:15|unique:users,phone',
        'sandi'     => 'required|string|min:8',
    ]);

    //tambahkan data user
    $new_user = User::query()->create([
        'name'      => $request->nama,
        'email'     => $request->surel,
        'phone'     => $request->telpon,
        'password'  => Hash::make($request->sandi) //hash password
    ]);
    //return dara user
    return response()->json($new_user);

   } catch (ValidationException $e) {
        return $e->validator->errors();
   }
});

// ubah data user
// parameter nama, surel, telpon, sandi
// method 'PUT' atau 'PATCH'
// data user yang akan diubah dicari berdasarkan id yang dikirim
// pada contoh ini id akan langsung diasosiasikan ke model user
Route::put('/user/edit/{user}', function(Request $request, User $user) {
        
    try{
        // code
        // validasi ubah data
         $validated = $request->validate([
        'nama'      => 'max:255',
        'surel'     => 'email|unique:users,email'.$user->id,
        'telpon'    => 'unique:users,phone'.$user->id,
        'sandi'     => 'min:8',
    ]);

    // ------- cara ang sederhana
    $user->update([
        'name' => $request->nama ?? $user->name,
        'email' => $request->surel ?? $user->email,
        'phone' => $request->telpon ?? $user->phone,
        'password' => $request->sandi ? Hash::make($request->sandi) : $user->password,
    ]);


    // salin data yang diterima ke variabel baru
    $data = $request->all();
    // jika ada data password pada array $data
    if(array_key_exists('sandi', $data)){
        // replace isi 'sandi' dengan hasil Hash 'sandi'
        $data['password'] = Hash::make($data['sandi']);
        unset($data['sandi']); //hapus data sandi yang belum di hash
    }
    // ubah data user
    $user->uppdate([
        'name' => $data['nama'] ?? $user->name,
        'email' => $data['surel'] ?? $user->email,
        'phone' => $data['telpon'] ?? $user->phone,
        'password' => $data['sandi'] ?? $user->password,
    ]);
    // kembalikan data user yang sudah diubah beserta pesan sukses
    return response()->json([
        'pesan'=>'Sukses diubah!','user'=>$user,
    ]);

    } catch (ValidationException $e) {
        return $e->validator->errors();
    }

});


// Hapus data user
// method "DELETE"
// request dilakukan dengan menyertakan id user yang akan dihapus
Route::delete('/user/delete/{user}', function(Request $request, User $user){

});


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
