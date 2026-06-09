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
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Document metadata
        $pdf->SetCreator('CV Generator');
        $pdf->SetAuthor($data['name'] ?? '');
        $pdf->SetTitle('Curriculum Vitae');
        $pdf->SetSubject('Generated CV');

        // Header & Footer
        $pdf->setPrintHeader(false); // disable default header
        $pdf->setPrintFooter(false); // disable default footer

        // Fonts & Margins
        $pdf->SetMargins(20, 20, 20);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetFont('helvetica', '', 12);

        $pdf->AddPage();
        $pdf->writeHTML($template, true, false, true, false, '');

        return $pdf->Output('cv.pdf', 'D'); // Force download
    }
}
