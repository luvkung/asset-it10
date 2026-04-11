<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{

	public function loginForm()
	{
    		return view('auth.login');
	}

public function logout()
{
    Session::flush(); // ź session ������
    return redirect('/'); // ��Ѻ�˹�� login
}


    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // ?? ���¡ API ���.
        $url = "https://intranet.pwa.co.th/login/webservice_reg10.php?username=$username&password=$password";

        $data = file_get_contents($url);

        // ?? �Ѵ string (�Ӥѭ)
        $str_left = substr($data, 1);
        $str_right = substr($str_left, 0, -2);

        $json = json_decode($str_right, true);

 if (!isset($json['check'])) {
        return back()->with('error', 'Login failed');
    }
        if ($json['check'] == "Pass") {

            // ?? �� session
            Session::put('user', [
                'username' => $json['user'],
                'name' => $json['Name'],
                'surname' => $json['Surname'],
                'jobname' => $json['Job_name'], 
		        'dept_code' => $json['dep_name'],
		        'div_name' => $json['div_name'],
                'position' => $json['Position']
            ]);

            return redirect('/dashboard');
        }

       
    }
}