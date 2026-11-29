<?php

use App\Data\ClientData;
use App\Data\FaqData;
use App\Data\PostData;
use App\Data\ProductData;
use Illuminate\Support\Facades\Validator;

it('validates client create and update payloads', function () {
    $createValidator = Validator::make(
        ['name' => ''],
        ClientData::getValidationRules([])
    );

    $updateValidator = Validator::make(
        ['name' => '', 'website' => 'not-a-url'],
        ClientData::getValidationRules([])
    );

    expect($createValidator->fails())->toBeTrue();
    expect($updateValidator->fails())->toBeTrue();
    expect($createValidator->errors()->get('name'))->toBeArray();
    expect($updateValidator->errors()->get('website'))->toBeArray();
});

it('validates faq and product payloads with structured rules', function () {
    $faqValidator = Validator::make(
        ['question' => '', 'answer' => ''],
        FaqData::getValidationRules([])
    );

    $productValidator = Validator::make(
        ['name' => '', 'product_category_id' => 'invalid', 'subcategory' => ''],
        ProductData::getValidationRules([])
    );

    expect($faqValidator->fails())->toBeTrue();
    expect($productValidator->fails())->toBeTrue();
    expect($faqValidator->errors()->get('question'))->toBeArray();
    expect($productValidator->errors()->get('product_category_id'))->toBeArray();
});

it('validates post payloads with required content and status rules', function () {
    $postValidator = Validator::make(
        ['title' => '', 'body' => '', 'status' => 'archived'],
        PostData::getValidationRules([])
    );

    expect($postValidator->fails())->toBeTrue();
    expect($postValidator->errors()->get('status'))->toBeArray();
});
