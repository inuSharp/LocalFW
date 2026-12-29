<?php

class BadRequestException extends Exception {}

class UniqueConstraintsException extends Exception {}

class ValidationException extends Exception {}

class RecordNotFoundException extends Exception {}

function errorHandle($exception)
{
    $code = 500;
    $orgMessage = $exception->getMessage();
    $message = 'Exception: ' . $orgMessage;
    Log::error($message);

    if (get_class($exception) === BadRequestException::class) {
        $code = 400;
        $message = $orgMessage;
    }
    if (get_class($exception) === UniqueConstraintsException::class) {
        $code = 400;
        $message = 'UniqueConstraintsException';
    }
    if (get_class($exception) === ValidationException::class) {
        $code = 422;
        $message = 'ValidationException';
    }
    if (get_class($exception) === RecordNotFoundException::class) {
        $code = 404;
        $message = 'RecordNotFoundException';
    }

    http_response_code($code);
    echo json_encode(['message' => $message]);
    exit();
}
