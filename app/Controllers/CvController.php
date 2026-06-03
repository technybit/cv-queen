<?php

namespace App\Controllers;
use TCPDF;

class CvController extends BaseController
{
    public function index()
    {
        // Show the form
        return view('cv_form');
    }

    public function generate()
    {
        // Get form data
        $data = $this->request->getPost();

        // Select template
        $template = view('templates/' . $data['template'], $data);

        // Generate PDF
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->writeHTML($template, true, false, true, false, '');
        $pdf->Output('cv.pdf', 'D'); // Force download
    }
}
