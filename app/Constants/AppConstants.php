<?php

namespace App\Constants;

/**
 * Application-wide constants
 */
class AppConstants
{
    /**
     * HTTP Status Codes
     */
    public const HTTP_UNPROCESSABLE_ENTITY = 422;

    public const HTTP_OK = 200;

    public const HTTP_CREATED = 201;

    public const HTTP_NO_CONTENT = 204;

    /**
     * Error Codes
     */
    public const ERROR_DUPLICATE_EMAIL = 'DUPLICATE_EMAIL';

    /**
     * Session Keys
     */
    public const SESSION_CURRENT_ORGANIZATION = 'current_organization_id';

    /**
     * File Storage
     */
    public const STORAGE_DISK_PUBLIC = 'public';

    public const STORAGE_AVATARS_PATH = 'avatars';

    /**
     * Pagination
     */
    public const DEFAULT_PAGINATION = 15;

    /**
     * Validation
     */
    public const MAX_STRING_LENGTH = 255;

    public const MAX_TEXT_LENGTH = 1000;
}
