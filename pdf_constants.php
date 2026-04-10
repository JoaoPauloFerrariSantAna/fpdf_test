<?php

namespace App\Pdf\Constants;

enum PdfConstants: string {
    case PDF_ORIENTATION = "P";
    case PDF_MEASUREMENT = "mm";
    case PDF_SIZE = "A4";
    case PDF_OUTPUT_DIR = __DIR__ . "\\output";
}
