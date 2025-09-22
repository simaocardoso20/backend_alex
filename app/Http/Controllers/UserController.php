<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportUsers;


class UserController extends Controller
{

    //função que carrega a view onde no futuro teremos um form para adicionar users
    public function createUser(){
        return view('users.add_user');
    }


    public function allUsers(){

        //simula ir à base de dados carregar todos os users
        $users = $this->getUsers();


        //Ir de forma real à base de dados
        //variavel que vai ao search e vê se tem alguma coisa se tive filtra se não fica igual
        $search = request()->query('search')? request()->query ('search'):false;

        // esta parte vai à base de dados e se tiver alguma coisa vai o que está no search se nao tiver não trás nada que vem do false
        $usersFromDB = $this->getUsersFromDB($search);

        $courseResp = DB::table('users')
                        ->where('id', 5)
                        ->select('name','email')
                        ->first();

        //dd($courseResp);

        //carrega a view users.all_users com os dados de $users e $usersFromDB
        return view('users.all_users', compact(
            'users',
            'usersFromDB',
            'courseResp'));


    }


     public function testSqlQueries(){

        //Query's SQL

        //Query de INSERT. No futuro, os dados a inserir vêm do formulário (request)
        // DB::table('users')->insert([
        //     'name'=> 'Alexandra MS',
        //     'email'=> 'alexams@mail.com',
        //     'password'=> '123456',
        // ]);

        //Query de UPDATE. No futuro, os dados a inserir vêm do formulário (request)
        // DB::table('users')
        // ->where('id',5)
        // ->update([
        //     'name'=> 'Rita',
        //     'address'=> 'Rua da Rita',
        //     'updated_at'=>now(),
        // ]);


         //UPDATE or INSERT
        // DB::table('users')->updateOrInsert(
        // [
        //     'email'=> 'alexandra@mail.com',
        // ],
        // [
        //     'name'=> 'Susana',
        //     'password'=>'123456',
        //     'updated_at'=> now(),
        // ]
        // );

        //Apagar o user com o Id 6
        // DB::table('users')
        // ->where('id',6)
        // ->delete();



        return response()->json('query ok!');
    }



   //função que retorna a view de um user (o que estámos a clicar)
    public function viewUser($id){
        $myUser = User::where('id', $id)->first();

        return view('users.show_user', compact('myUser'));
    }

    public function deleteUser($id){
        Task::where('user_id', $id)->delete();
        Db::table('users')->where('id', $id)->delete();

        return back();
    }

     public function storeUser(Request $request){

        $request->validate([
        'name' => 'string|max:50|required',
        'email' => 'required|unique:users|email'
        ]);

        User::insert([
            'name'=> $request->name,
            'email' => $request->email,
            'password'=>Hash::make($request->password),


        ]);

        return redirect()->route('users.all')->with('message', 'Utilizador adicinado com sucesso!');

    }
      
       public function exportUsers(){
 
        return Excel::download(new ExportUsers, 'users.xlsx');
 
    }

  public function updateUser(Request $request){
        // dd($request->all());

        $request->validate([
            'name' => 'required',
            'photo' => 'image', // validação para o upload da imagem
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = Storage::putFile('documents', $request->photo);
        }

        User::where('id', $request->id)
        ->update([
            'photo' => $photoPath,
            'name' => $request->name,
            'nif'=> $request->nif,
            'address'=> $request->address,
        ]);

        return redirect()->route('users.all')->with('message', 'Utilizador actualizado com sucesso!');

    }

    private function getUsers(){

         //simula ir à base de dados carregar todos os users
        $users = ([
            ['id' => 1, 'name'=> 'Rita', 'phone'=> '915555555'],
            ['id' => 2, 'name'=> 'Rui', 'phone'=> '915555555'],
            ['id' => 3, 'name'=> 'Patrícia', 'phone'=> '915555555'],
        ]);
        return $users;
    }

    private function getUsersFromDB($search){
        //query real que vai à base de dados buscar os users
        $query=db::table('users');

        if($search){
        $query  ->where('name', 'LIKE', "%{$search}%") //tem de ser "" para ser mais forte se não só lê o search sem ser o para trás e para a frente. Não é case sensitive ele identifica tanto as Maiusculas como minusculas

                ->orWhere('email', 'LIKE',"%{$search}%" )
                ->orWhere('nif','LIKE', "%{$search}%");
        }

        $users = $query->get();



        //Debug para ver se estamos a receber os users
        // dd($users);

        return $users;
    }
}
