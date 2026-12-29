<?php

class Validator
{
    public static $validated = [];
    public static $validationErrors = [];
    public static $validationErrorExists = false;

    public static function getValidatedRequest($rules, $attributes = [], $messages = [])
    {
        self::$validated = [];
        self::$validationErrors = [];
        self::$validationErrorExists = false;
        foreach ($rules as $attributeName => $rule) {
            self::validate($attributeName, $rule);
        }
        if (self::$validationErrorExists) {
            throw new BadRequestException('無効なリクエスト: ' . self::getValidationErrorMessagesStr());
        }
        return self::$validated;
    }

    private static function validate($attributeName, $rule)
    {
        self::$validationErrors[$attributeName] = [];
        $isNullable = in_array('nullable', $rule);
        if ($isNullable) {
            unset($rule['nullable']);
            $rule = array_values($rule);
        }

        $isInvalid = false;
        $value = request($attributeName, null);
        foreach ($rule as $item) {
            if ($item === 'required') {
                if (is_null($value) || trim($value) === '') {
                    $isInvalid = true;
                    self::$validationErrorExists = true;
                    self::$validationErrors[$attributeName][] = $attributeName . 'は必須です。';
                }

                continue;
            }

            if ($item === 'integer') {
                if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $isInvalid = true;
                    self::$validationErrorExists = true;
                    self::$validationErrors[$attributeName][] = $attributeName . 'は整数を指定してください。';
                }
                continue;
            }

            throw new \Exception('想定外のルール');
        }
        if (!$isInvalid) {
            self::$validated[$attributeName] = $value;
            unset(self::$validationErrors[$attributeName]);
        }
    }

    private static function getValidationErrorMessagesStr()
    {
        $message = '';
        foreach (self::$validationErrors as $attribute => $messages) {
            $message .= implode("\n", $messages) . "\n";
        }
        return $message;
    }
}
