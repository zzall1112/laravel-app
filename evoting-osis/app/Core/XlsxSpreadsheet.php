<?php
declare(strict_types=1);

final class XlsxSpreadsheet
{
    public static function readRows(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZIP harus diaktifkan untuk membaca file XLSX.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File bukan Excel XLSX yang valid atau file rusak.');
        }

        try {
            if ($zip->numFiles > 100) {
                throw new RuntimeException('File Excel berisi terlalu banyak komponen.');
            }
            $uncompressedSize = 0;
            for ($index = 0; $index < $zip->numFiles; $index++) {
                $stat = $zip->statIndex($index);
                $uncompressedSize += (int) ($stat['size'] ?? 0);
                if ($uncompressedSize > 20 * 1024 * 1024) {
                    throw new RuntimeException('Ukuran isi file Excel setelah dibuka terlalu besar.');
                }
            }

            $sharedStrings = [];
            $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedXml !== false) {
                $sharedDocument = self::parseXml($sharedXml);
                foreach ($sharedDocument->xpath('//*[local-name()="si"]') ?: [] as $item) {
                    $text = '';
                    foreach ($item->xpath('.//*[local-name()="t"]') ?: [] as $part) {
                        $text .= (string) $part;
                    }
                    $sharedStrings[] = $text;
                }
            }

            $workbookXml = $zip->getFromName('xl/workbook.xml');
            $relationshipsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
            if ($workbookXml === false || $relationshipsXml === false) {
                throw new RuntimeException('Struktur workbook Excel tidak lengkap.');
            }

            $workbook = self::parseXml($workbookXml);
            $sheets = $workbook->xpath('//*[local-name()="sheet"]');
            if (!$sheets || !isset($sheets[0])) {
                throw new RuntimeException('File Excel tidak memiliki lembar kerja.');
            }

            $relationshipId = '';
            foreach ($sheets[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships') as $name => $value) {
                if ($name === 'id') {
                    $relationshipId = (string) $value;
                    break;
                }
            }

            $relationships = self::parseXml($relationshipsXml);
            $sheetPath = '';
            foreach ($relationships->xpath('//*[local-name()="Relationship"]') ?: [] as $relationship) {
                if ((string) ($relationship['Id'] ?? '') !== $relationshipId) {
                    continue;
                }

                $target = (string) ($relationship['Target'] ?? '');
                if (strpos($target, '/') === 0) {
                    $sheetPath = ltrim($target, '/');
                    if (strpos($sheetPath, 'xl/worksheets/') !== 0) {
                        throw new RuntimeException('Lokasi lembar kerja Excel tidak valid.');
                    }
                } elseif (strpos($target, 'worksheets/') === 0) {
                    $sheetPath = 'xl/' . $target;
                } else {
                    throw new RuntimeException('Lokasi lembar kerja Excel tidak valid.');
                }
                if (strpos($sheetPath, '..') !== false || strpos($sheetPath, '\\') !== false) {
                    throw new RuntimeException('Lokasi lembar kerja Excel tidak valid.');
                }
                break;
            }
            if ($sheetPath === '') {
                throw new RuntimeException('Lembar kerja pertama pada Excel tidak ditemukan.');
            }

            $sheetXml = $zip->getFromName($sheetPath);
            if ($sheetXml === false) {
                throw new RuntimeException('Isi lembar kerja Excel tidak ditemukan.');
            }
            $sheet = self::parseXml($sheetXml);
            $rows = [];

            foreach ($sheet->xpath('//*[local-name()="sheetData"]/*[local-name()="row"]') ?: [] as $row) {
                $values = [];
                foreach ($row->xpath('./*[local-name()="c"]') ?: [] as $cell) {
                    $reference = (string) ($cell['r'] ?? '');
                    if (!preg_match('/^([A-Z]+)/', $reference, $match)) {
                        continue;
                    }

                    $column = self::columnIndex($match[1]);
                    $type = (string) ($cell['t'] ?? '');
                    if ($type === 'inlineStr') {
                        $value = '';
                        foreach ($cell->xpath('.//*[local-name()="t"]') ?: [] as $part) {
                            $value .= (string) $part;
                        }
                    } else {
                        $nodes = $cell->xpath('./*[local-name()="v"]');
                        $value = isset($nodes[0]) ? (string) $nodes[0] : '';
                        if ($type === 's') {
                            $value = $sharedStrings[(int) $value] ?? '';
                        }
                    }

                    $values[$column] = trim($value);
                }

                if ($values !== []) {
                    $rows[] = $values;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    public static function download(string $filename, array $headers, array $rows): void
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZIP harus diaktifkan untuk membuat file XLSX.');
        }

        $data = [$headers];
        foreach ($rows as $row) {
            $data[] = array_values($row);
        }

        $xmlRows = '';
        foreach ($data as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $xmlRows .= '<row r="' . $excelRow . '">';
            foreach (array_values($row) as $columnIndex => $value) {
                $reference = self::columnName($columnIndex + 1) . $excelRow;
                $text = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $style = $columnIndex === 0 ? ' s="1"' : '';
                $xmlRows .= '<c r="' . $reference . '"' . $style . ' t="inlineStr"><is><t xml:space="preserve">'
                    . $text . '</t></is></c>';
            }
            $xmlRows .= '</row>';
        }

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                . '</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                . '</Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
                . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<sheets><sheet name="Data" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                . '</Relationships>',
            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
                . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
                . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
                . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                . '<xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs>'
                . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
                . '</styleSheet>',
            'xl/worksheets/sheet1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<cols><col min="1" max="1" width="18" style="1" customWidth="1"/></cols><sheetData>'
                . $xmlRows . '</sheetData></worksheet>',
        ];

        $temporaryFile = tempnam(sys_get_temp_dir(), 'evoting_xlsx_');
        if ($temporaryFile === false) {
            throw new RuntimeException('File sementara Excel tidak dapat dibuat.');
        }

        try {
            $zip = new ZipArchive();
            if ($zip->open($temporaryFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('File Excel tidak dapat disiapkan untuk diunduh.');
            }
            foreach ($files as $name => $content) {
                if (!$zip->addFromString($name, $content)) {
                    $zip->close();
                    throw new RuntimeException('Gagal menulis file Excel untuk diunduh.');
                }
            }
            $zip->close();

            $content = file_get_contents($temporaryFile);
            if ($content === false) {
                throw new RuntimeException('File Excel yang dibuat tidak dapat dibaca.');
            }
        } finally {
            unlink($temporaryFile);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        header('Content-Length: ' . strlen($content));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo $content;
    }

    private static function parseXml(string $xml): SimpleXMLElement
    {
        if (stripos($xml, '<!DOCTYPE') !== false || stripos($xml, '<!ENTITY') !== false) {
            throw new RuntimeException('File Excel berisi XML yang tidak diizinkan.');
        }

        $previousErrorMode = libxml_use_internal_errors(true);
        $document = simplexml_load_string($xml, SimpleXMLElement::class, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);
        if (!$document) {
            throw new RuntimeException('Struktur Excel tidak valid atau rusak.');
        }

        return $document;
    }

    private static function columnIndex(string $letters): int
    {
        $index = 0;
        foreach (str_split($letters) as $letter) {
            $index = $index * 26 + ord($letter) - 64;
        }

        return $index - 1;
    }

    private static function columnName(int $index): string
    {
        $name = '';
        while ($index > 0) {
            $index--;
            $name = chr(65 + ($index % 26)) . $name;
            $index = intdiv($index, 26);
        }

        return $name;
    }
}
