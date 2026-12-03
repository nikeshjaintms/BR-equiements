<?php

namespace App\Services;

use SimpleXMLElement;
use ZipArchive;

class ExcelReader
{
    /**
     * Parse an uploaded .xlsx or .csv file into an array of associative rows
     * using the first row as column headers.
     *
     * @return array{headers: string[], rows: array<int, array<string, string>>}
     */
    public static function parse(string $filePath, string $extension): array
    {
        $ext = strtolower($extension);
        if ($ext === 'csv') {
            return self::parseCsv($filePath);
        }

        if ($ext === 'xlsx') {
            return self::parseXlsx($filePath);
        }

        throw new \InvalidArgumentException('Unsupported file format. Please upload an .xlsx or .csv file.');
    }

    private static function parseCsv(string $filePath): array
    {
        $rows = [];
        $headers = [];
        if (($handle = fopen($filePath, 'r')) !== false) {
            $lineIndex = 0;
            while (($data = fgetcsv($handle)) !== false) {
                if ($lineIndex === 0) {
                    $headers = array_map(fn($h) => trim((string) $h), $data);
                } else {
                    if (count(array_filter($data, fn($v) => trim((string) $v) !== '')) === 0) {
                        continue;
                    }
                    $row = [];
                    foreach ($headers as $i => $header) {
                        if ($header !== '') {
                            $row[$header] = trim((string) ($data[$i] ?? ''));
                        }
                    }
                    $rows[] = $row;
                }
                $lineIndex++;
            }
            fclose($handle);
        }

        return [
            'headers' => array_values(array_filter($headers, fn($h) => $h !== '')),
            'rows' => $rows,
        ];
    }

    private static function parseXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Unable to open the .xlsx file.');
        }

        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml !== false) {
            $xml = new SimpleXMLElement($sharedStringsXml);
            foreach ($xml->si as $si) {
                if (isset($si->t)) {
                    $sharedStrings[] = (string) $si->t;
                } elseif (isset($si->r)) {
                    $text = '';
                    foreach ($si->r as $r) {
                        $text .= (string) $r->t;
                    }
                    $sharedStrings[] = $text;
                } else {
                    $sharedStrings[] = '';
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new \RuntimeException('Could not find worksheet data in the .xlsx file.');
        }

        $xml = new SimpleXMLElement($sheetXml);
        $rawRows = [];

        foreach ($xml->sheetData->row as $row) {
            $rowData = [];
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $colIndex = self::columnIndexFromRef($ref);
                $type = (string) $cell['t'];
                $value = isset($cell->v) ? (string) $cell->v : '';

                if ($type === 's' && $value !== '') {
                    $value = $sharedStrings[(int) $value] ?? '';
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    $value = (string) $cell->is->t;
                }

                $rowData[$colIndex] = trim($value);
            }
            if (!empty($rowData)) {
                ksort($rowData);
                $maxCol = max(array_keys($rowData));
                $normalized = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $normalized[] = $rowData[$i] ?? '';
                }
                $rawRows[] = $normalized;
            }
        }

        if (empty($rawRows)) {
            return ['headers' => [], 'rows' => []];
        }

        $headers = array_map(fn($h) => trim((string) $h), array_shift($rawRows));
        $rows = [];
        foreach ($rawRows as $data) {
            if (count(array_filter($data, fn($v) => $v !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($headers as $i => $header) {
                if ($header !== '') {
                    $row[$header] = $data[$i] ?? '';
                }
            }
            $rows[] = $row;
        }

        return [
            'headers' => array_values(array_filter($headers, fn($h) => $h !== '')),
            'rows' => $rows,
        ];
    }

    private static function columnIndexFromRef(string $ref): int
    {
        $letters = preg_replace('/[0-9]/', '', $ref);
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord(strtoupper($letters[$i])) - ord('A') + 1);
        }
        return $index - 1;
    }
}
