<?php

namespace App\Constants;


class AppConstants
{
    public const HTTP_OK = 200;
    public const HTTP_CREATED = 201;
    public const HTTP_BAD_REQUEST = 400;
    public const HTTP_INTERNAL_SERVER_ERROR = 500;

    public const RESPONSE_SUCCESS_KEY = 'success';
    public const RESPONSE_MESSAGE_KEY = 'message';
    public const RESPONSE_DATA_KEY = 'data';

    public const REGISTER_SUCCESS = 'User registered successfully';
    public const LOGIN_SUCCESS = 'Login successful';
    public const LOGOUT_SUCCESS = 'Logged out successfully';
    public const INVALID_CREDENTIALS = 'Invalid credentials';
    public const UNAUTHORIZED = 'Unauthorized access';

    public const USERNAME = 'username';
    public const EMAIL = 'email';
    public const PASSWORD = 'password';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';
    public const DELETED_AT = 'deleted_at';

    public const CATEGORY_NAME = 'category_name';
    public const CATEGORY_ID = 'category_id';
    public const DRAFT = 'product_draft';
    public const DRAFTS = 'product_drafts';
    public const PUBLISHED = 'product_published';
    public const PUBLISHEDS = 'product_publisheds';
    public const CREATED_BY_ID = 'created_by_id';
    public const UPDATED_BY_ID = 'updated_by_id';
    public const ACTIVE = 'is_active';
    public const DISCONTINUTED = 'is_discontinued';
    public const LIVE = 'is_live';
    public const MOLECULE_NAME = 'molecule_name';
    public const MOLECULE_ID = 'molecule_id';
    public const WS_CODE = 'ws_code';
    public const PRODUCT_NAME = 'product_name';
    public const IMAGE_URL = 'image_url';
    public const COMBINATION = 'combination';
    public const ASSURED = 'is_assured';
    public const DRAFT_ID = 'product_draft_id';
    public const IMAGES = 'images';
    public const POSITION = 'position';
    public const TOKEN_NAME = 'auth_token';

    // Category
    public const CATEGORY_FETCH_SUCCESS = 'Category details fetched successfully';

    // Molecule
    public const MOLECULE_CREATE_SUCCESS = 'Molecule created successfully';
    public const MOLECULE_UPDATE_SUCCESS = 'Molecule updated successfully';
    public const MOLECULE_DELETE_SUCCESS = 'Molecule deleted successfully';
    public const MOLECULE_FETCH_SUCCESS = 'Molecule details fetched successfully';

    //Product Draft
    public const PRODUCT_DRAFT_CREATED = 'Product draft created successfully.';
    public const PRODUCT_DRAFT_UPDATED = 'Product draft updated successfully.';
    public const PRODUCT_DRAFT_DELETED = 'Product draft deleted successfully.';
    public const PRODUCT_DRAFT_FETCHED = 'Product draft details fetched successfully.';
    public const PRODUCT_DRAFT_NOT_FOUND = 'Product draft not found.';

    // Product Publish
    public const PRODUCT_PUBLISH_CREATED = 'Product published successfully.';
    public const PRODUCT_PUBLISH_UPDATED = 'Product publish updated successfully.';
    public const PRODUCT_PUBLISH_DELETED = 'Product publish deleted successfully.';
    public const PRODUCT_PUBLISH_FETCHED = 'Product publish details fetched successfully.';
    public const PRODUCT_ALREADY_PUBLISHED = 'Product is already published.';

    // General
    public const JOB_QUEUED_SUCCESS = 'Job queued successfully.';
    public const VALIDATION_FAILED = 'Validation failed.';
    public const UNKNOWN_ERROR = 'An unexpected error occurred. Please try again later.';


    //Route Constants

    public const ROUTE_LOGIN = 'login';
    public const ROUTE_REGISTER = 'register';
    public const ROUTE_LOGOUT = 'logout';
    public const ROUTE_CATEGORY = 'category';
    public const ROUTE_MOLECULE = 'molecule';
    public const ROUTE_PRODUCT_DRAFT = 'product-draft';
    public const ROUTE_PRODUCT_PUBLISH = 'product-publish';


    //RouteName constants

    //auth
    public const ROUTE_NAME_LOGIN = 'login';
    public const ROUTE_NAME_REGISTER = 'register';
    public const ROUTE_NAME_LOGOUT = 'logout';

    //category
    public const ROUTE_NAME_GET_CATEGORY_BY_ID = 'getCategoryById';
    public const ROUTE_NAME_GET_CATEGORY = 'getCategory';

    //molecule
    public const ROUTE_NAME_GET_MOLECULE_BY_ID = 'getMoleculeById';
    public const ROUTE_NAME_GET_MOLECULE = 'getMolecule';
    public const ROUTE_NAME_CREATE_MOLECULE = 'createMolecule';
    public const ROUTE_NAME_UPDATE_MOLECULE = 'updateMolecule';
    public const ROUTE_NAME_DELETE_MOLECULE = 'deleteMolecule';

    //product draft
    public const ROUTE_NAME_CREATE_DRAFT = 'createProductDraft';
    public const ROUTE_NAME_UPDATE_DRAFT = 'updateProductDraft';
    public const ROUTE_NAME_DELETE_DRAFT = 'deleteProductDraft';
    public const ROUTE_NAME_GET_DRAFT_BY_ID = 'getProductDraftById';
    public const ROUTE_NAME_GET_DRAFT = 'getProductDraft';

    //product publish
    public const ROUTE_NAME_CREATE_PRODUCT_PUBLISH = 'createProductPublish';
    public const ROUTE_NAME_UPDATE_PRODUCT_PUBLISH = 'updateProductPublish';
    public const ROUTE_NAME_DELETE_PRODUCT_PUBLISH = 'deleteProductPublish';
    public const ROUTE_NAME_GET_PUBLISH_BY_ID = 'getProductPublishById';
    public const ROUTE_NAME_GET_PUBLISH = 'getProductPublish';

    public const VALIDATION_ERROR = 'Validation error occurred';
    public const SERVER_ERROR = 'An internal server error occurred';
    public const RESOURCE_NOT_FOUND = 'Requested resource not found';
}
