<?php

namespace App\Form;

use App\Entity\CryptoAsset;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CryptoAssetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('name', TextType::class, [
            'label' => 'Nom',
        ])
        ->add('symbol', TextType::class, [
            'label' => 'Symbole',
        ])
        ->add('quantity', NumberType::class, [
            'label' => 'Quantité',
            'scale' => 4,
        ])
        ->add('wallet', null, [
            'disabled' => true,
            'label'    => 'Wallet',
        ])
        ->add('imageFile', FileType::class, [
            'label' => 'Image (JPEG/PNG)',
            'mapped' => false,      
            'required' => false,    
        ])
        ;
    }
    
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CryptoAsset::class,
        ]);
    }
}
