<?php

require_once __DIR__ . "\\Fpdf\\Fpdf.php";
require_once __DIR__ . "\\pdf_constants.php";
require_once __DIR__ . "\\pdf_text_constants.php";

use App\Pdf\Constants\PdfConstants; 
use App\Pdf\Constants\PdfTextConstants; 

function create_pdf_file(string $pdf_name): void
{
    $handler = fopen($pdf_name, "w");

    fwrite($handler, "");
    fclose($handler);
}

function pdf_create_default(): Fpdf
{
    $pdf = new Fpdf(
        PdfConstants::PDF_ORIENTATION->value,
        PdfConstants::PDF_MEASUREMENT->value,
        PdfConstants::PDF_SIZE->value
    );

    $pdf->SetFont(
        PdfTextConstants::PDF_TEXT_FONT->value, 
        PdfTextConstants::PDF_TEXT_STYLE->value,
        intval(PdfTextConstants::PDF_TEXT_SIZE->value)
    );
    
    return $pdf; 
}

function pdf_insert_data(Fpdf $pdf): void
{
    $pdf->AddPage();
    $pdf->Cell(40, 10, "Hello World", "B", 1);
}
    
function pdf_store(Fpdf $pdf, string $output_path): void
{
    $pdf->Output("F", $output_path);
}

function main(): int
{
    $path = PdfConstants::PDF_OUTPUT_DIR->value . "\\test.pdf";
    $pdf = pdf_create_default();

    create_pdf_file($path);

    for($i = 0; $i <= 100; $i++)
    {
        pdf_insert_data($pdf);
    }

    pdf_store($pdf, $path);

    return 0;
}

main();