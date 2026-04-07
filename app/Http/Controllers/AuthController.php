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
    Session::flush(); // ลบ session ทั้งหมด
    return redirect('/'); // กลับไปหน้า login
}


    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // ?? เรียก API กปภ.
        $url = "https://intranet.pwa.co.th/login/webservice_reg10.php?username=$username&password=$password";

        $data = file_get_contents($url);

        // ?? ตัด string (สำคัญ)
        $str_left = substr($data, 1);
        $str_right = substr($str_left, 0, -2);

        $json = json_decode($str_right, true);

 if (!isset($json['check'])) {
        return back()->with('error', 'Login failed');
    }
        if ($json['check'] == "Pass") {

            // ?? เก็บ session
            Session::put('user', [
                'username' => $json['user'],
                'name' => $json['Name'],
                'surname' => $json['Surname'],
                'jobname' => $json['Job_name'], 
		'dep_name' => $json['dep_name'],
		'div_name' => $json['div_name'],
                'position' => $json['Position']
            ]);

            return redirect('/dashboard');
        }

       
    }
}