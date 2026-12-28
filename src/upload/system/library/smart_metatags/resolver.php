<?php
/** Pure metadata resolver: no database writes or OpenCart dependencies. */
class SmartMetatagsResolver {
    public function apply(array $record, $titleMask, $descriptionMask) {
        $name = isset($record['name']) ? trim((string)$record['name']) : '';
        if ($name === '') {
            return $record;
        }
        $h1 = isset($record['meta_h1']) ? trim((string)$record['meta_h1']) : '';
        if ($h1 === '') {
            $h1 = $name;
        }
        if (!isset($record['meta_title']) || trim((string)$record['meta_title']) === '') {
            if (trim((string)$titleMask) !== '') {
                $record['meta_title'] = strtr((string)$titleMask, array('{h1}' => $h1, '{name}' => $name));
            }
        }
        if (!isset($record['meta_description']) || trim((string)$record['meta_description']) === '') {
            if (trim((string)$descriptionMask) !== '') {
                $record['meta_description'] = strtr((string)$descriptionMask, array('{h1}' => $h1, '{name}' => $name));
            }
        }
        return $record;
    }
}
