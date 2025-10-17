<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index($locale='')
    {
        if ($locale === '') {
			
            return redirect()->to($this->locale);
			
		}
		
        $this->request->setLocale($locale);
		
		session()->set('locale', $locale);
		
        return view("Home/index");
    }

    public function testEmail()
    {
    
        $email = \Config\Services::email();

        $email->setTo('cshocpetzera@gmail.com');
        $email->setSubject('Prueba de envío desde CodeIgniter 4');
        $email->setMessage('<h2>¡Hola!</h2><p>Este es un correo enviado con Gmail y CodeIgniter 4.</p>');

        if ($email->send()) {
            echo "✅ Correo enviado correctamente.";
        } else {
            echo "❌ Error al enviar el correo.";
            print_r($email->printDebugger(['headers']));
    }
}
}