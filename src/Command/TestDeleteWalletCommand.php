<?php

namespace App\Command;

use App\Entity\Member;
use App\Repository\MemberRepository;
use App\Repository\WalletRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:test-delete-wallet',
    description: 'Test deletion of a wallet and its assets via WalletRepository::remove().',
)]
class TestDeleteWalletCommand extends Command
{
    public function __construct(
        private MemberRepository $memberRepository,
        private WalletRepository $walletRepository,
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        
        /** @var Member|null $member */
        $member = $this->memberRepository->findOneBy(['email' => 'alice@localhost']);

        if (! $member) {
            $output->writeln('<error>Alice not found</error>');
            return Command::FAILURE;
        }

        $wallet = $member->getWallet();

        if (! $wallet) {
            $output->writeln('<comment>Alice has no wallet</comment>');
            return Command::SUCCESS;
        }

        $output->writeln(sprintf('Deleting wallet id=%d of member %s', $wallet->getId(), $member->getEmail()));

        
        $this->walletRepository->remove($wallet, true);

        $output->writeln('<info>Wallet deleted.</info>');

        return Command::SUCCESS;
    }
}
