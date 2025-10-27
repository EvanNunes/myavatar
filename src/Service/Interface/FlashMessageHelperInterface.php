<?php

namespace App\Service\Interface;

use Symfony\Component\Form\FormInterface;

interface FlashMessageHelperInterface
{
    public function addFormErrorsAsFlash(FormInterface $form): void;
}