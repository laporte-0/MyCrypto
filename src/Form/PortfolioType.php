<?php

namespace App\Form;

use App\Entity\Portfolio;
use App\Entity\CryptoAsset;
use App\Entity\Member;
use App\Repository\CryptoAssetRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PortfolioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        
        /** @var Portfolio|null $portfolio */
        $portfolio = $options['data'] ?? null;
        $member    = $portfolio?->getCreateur();
        
        $builder
        ->add('description', TextareaType::class, [
            'label'    => 'Description du portfolio',
            'required' => true,
        ])
        ->add('publiee', CheckboxType::class, [
            'label'    => 'Publié',
            'required' => false,
        ])
        ->add('createur', EntityType::class, [
            'class'        => Member::class,
            'choice_label' => 'email',
            'label'        => 'Créateur',
            'disabled'     => true,
        ])
        ->add('cryptoAssets', EntityType::class, [
            'class'         => CryptoAsset::class,
            'choice_label'  => 'name',
            'label'         => 'Crypto-assets du membre',
            
            'by_reference'  => false,
            'multiple'      => true,
            
            'expanded'      => true,
            
            'query_builder' => function (CryptoAssetRepository $er) use ($member) {
            
        if (!$member) {
            return $er->createQueryBuilder('c')
            ->where('1 = 0');
        }
        
        
        return $er->createQueryBuilder('c')
        ->leftJoin('c.wallet', 'w')
        ->leftJoin('w.member', 'm')
        ->andWhere('m = :member')
        ->setParameter('member', $member);
            },
            ])
            ;
    }
    
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Portfolio::class,
        ]);
    }
}
