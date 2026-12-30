import type { ReactNode } from 'react';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { cn } from '@/lib/utils';
import type { RegisteredUser } from '@/types';

type UserDetails = Omit<RegisteredUser, 'temporary_password'>;

type ConfirmDialogProps = {
    isOpen: boolean;
    user: UserDetails;
    processing: boolean;
    onBack: () => void;
    onConfirm: () => void;
};

/** 登録する前に、入力した値を確かめる枠 */
export function UserRegistrationConfirmDialog({
    isOpen,
    user,
    processing,
    onBack,
    onConfirm,
}: ConfirmDialogProps) {
    return (
        <Dialog
            open={isOpen}
            onOpenChange={(open) => !open && !processing && onBack()}
        >
            <DialogContent
                showCloseButton={false}
                overlayClassName="bg-black/50"
                className={contentClassName}
            >
                <DialogTitle className={titleClassName}>
                    利用者登録確認
                </DialogTitle>
                <DialogDescription className="sr-only">
                    内容を確かめて、登録を押してください
                </DialogDescription>

                <dl className={listClassName}>
                    <UserDetailRows user={user} />
                </dl>

                <div className="mt-15 flex flex-col items-center gap-4">
                    <Button
                        type="button"
                        disabled={processing}
                        onClick={onConfirm}
                        className={primaryButtonClassName}
                    >
                        {processing && <Spinner />}
                        登録
                    </Button>
                    <Button
                        type="button"
                        variant="link"
                        disabled={processing}
                        onClick={onBack}
                        className="text-library-ink h-11 text-lg font-normal underline"
                    >
                        戻る
                    </Button>
                </div>
            </DialogContent>
        </Dialog>
    );
}

type CompleteDialogProps = {
    user: RegisteredUser;
    onComplete: () => void;
};

/**
 * 登録の完了と仮パスワードを見せる枠。
 * 書き写す前に消えないよう、「完了」を押したときだけ閉じる
 */
export function UserRegistrationCompleteDialog({
    user,
    onComplete,
}: CompleteDialogProps) {
    return (
        <Dialog open>
            <DialogContent
                showCloseButton={false}
                overlayClassName="bg-black/50"
                className={contentClassName}
                onEscapeKeyDown={(event) => event.preventDefault()}
                onInteractOutside={(event) => event.preventDefault()}
            >
                <DialogTitle className={titleClassName}>
                    正常に登録されました
                </DialogTitle>
                <SuccessMark />

                <dl className={listClassName}>
                    <UserDetailRows user={user} />
                    <DetailRow label="仮パスワード">
                        <TemporaryPassword value={user.temporary_password} />
                    </DetailRow>
                </dl>

                <DialogDescription className="text-library-ink mt-6 text-center text-base">
                    仮パスワードを紙に書いて渡してください。完了を押すと、もう表示できません。
                </DialogDescription>

                <Button
                    type="button"
                    onClick={onComplete}
                    className={cn(primaryButtonClassName, 'mx-auto mt-6 flex')}
                >
                    完了
                </Button>
            </DialogContent>
        </Dialog>
    );
}

export const contentClassName =
    'text-library-ink block max-h-[calc(100svh-2rem)] overflow-y-auto rounded-[20px] border-0 bg-white px-5 pt-12 pb-10 sm:max-w-[calc(100%-2rem)] lg:max-w-256';

export const titleClassName = 'text-center text-2xl leading-9 font-bold';

export const listClassName =
    'mx-auto mt-10 flex w-full max-w-120 flex-col gap-6';

export const primaryButtonClassName =
    'bg-library-orange hover:bg-library-orange/90 h-13 w-full max-w-80 rounded-[5px] text-lg font-bold text-white shadow-none';

function UserDetailRows({ user }: { user: UserDetails }) {
    return (
        <>
            <DetailRow label="利用者ID">{user.user_card_id}</DetailRow>
            <DetailRow label="名前">{user.name}</DetailRow>
            <DetailRow label="電話番号">{user.phone}</DetailRow>
            <DetailRow label="よく使う館">
                {user.home_facility_name ?? 'なし'}
            </DetailRow>
            <DetailRow label="メールアドレス">{user.email || 'なし'}</DetailRow>
        </>
    );
}

export function DetailRow({
    label,
    children,
}: {
    label: string;
    children: ReactNode;
}) {
    return (
        <div className="flex flex-col text-lg sm:flex-row sm:items-center">
            <dt className="shrink-0 sm:w-41">{label}</dt>
            <span className="hidden w-14 shrink-0 sm:block" aria-hidden="true">
                -
            </span>
            <dd className="min-w-0 font-medium break-words">{children}</dd>
        </div>
    );
}

/** 書き写しやすいよう4文字ずつ離す。コピーしたときに空白が入らないよう、余白で離す */
export function TemporaryPassword({ value }: { value: string }) {
    return (
        <span className="font-mono text-3xl font-bold">
            <span className="mr-4">{value.slice(0, 4)}</span>
            <span>{value.slice(4)}</span>
        </span>
    );
}

export function SuccessMark() {
    return (
        <svg
            viewBox="0 0 120 120"
            className="mx-auto mt-4 size-30"
            aria-hidden="true"
        >
            <clipPath id="success-mark-circle">
                <circle cx="60" cy="60" r="60" />
            </clipPath>
            <circle cx="60" cy="60" r="60" className="fill-library-success" />
            <path
                d="M97 36 L160 99 L110 150 L51 89 Z"
                clipPath="url(#success-mark-circle)"
                className="fill-library-success-shade"
            />
            <path
                d="M27 64 L48 82 L91 37"
                fill="none"
                stroke="white"
                strokeWidth="17"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
        </svg>
    );
}
