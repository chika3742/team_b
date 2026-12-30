import { useForm } from '@inertiajs/react';
import type { SubmitEvent } from 'react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { inputClassName } from '@/components/user-profile-fields';
import {
    contentClassName,
    DetailRow,
    listClassName,
    primaryButtonClassName,
    SuccessMark,
    TemporaryPassword,
    titleClassName,
} from '@/components/user-registration-dialogs';
import { cn } from '@/lib/utils';
import { store } from '@/routes/staff/users/temporary-password';

type User = {
    id: number;
    user_card_id: string;
    name: string;
};

type ConfirmDialogProps = {
    user: User;
    onClose: () => void;
};

/** 仮パスワードを発行する前に、職員本人かをパスワードで確かめる枠 */
export function TemporaryPasswordConfirmDialog({
    user,
    onClose,
}: ConfirmDialogProps) {
    const { data, setData, submit, processing, errors, reset } = useForm({
        password: '',
    });

    function issue(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        submit(store(user.id), {
            // POST の URL に変わると、再読み込みでページが見つからなくなる
            preserveUrl: true,
            onSuccess: onClose,
            onError: () => reset('password'),
        });
    }

    return (
        <Dialog open onOpenChange={(open) => !open && !processing && onClose()}>
            <DialogContent
                showCloseButton={false}
                overlayClassName="bg-black/50"
                className={contentClassName}
            >
                <DialogTitle className={titleClassName}>
                    パスワードの再設定
                </DialogTitle>
                <DialogDescription className="text-library-ink mt-6 text-center text-lg">
                    {user.name}
                    さんの仮パスワードを発行します。今のパスワードは使えなくなります。
                </DialogDescription>

                <form
                    onSubmit={issue}
                    className="mx-auto mt-10 w-full max-w-120"
                >
                    <Label
                        htmlFor="password"
                        className="mb-3.5 block text-lg font-normal"
                    >
                        職員（あなた）のパスワード
                    </Label>
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        autoComplete="off"
                        value={data.password}
                        onChange={(event) =>
                            setData('password', event.target.value)
                        }
                        aria-invalid={errors.password ? true : undefined}
                        aria-describedby="password-error"
                        className={inputClassName}
                        toggleClassName="text-library-ink-muted hover:text-library-ink"
                    />
                    <InputError
                        id="password-error"
                        role="alert"
                        message={errors.password}
                        className="mt-2 text-base text-red-700 dark:text-red-700"
                    />

                    <div className="mt-10 flex flex-col items-center gap-4">
                        <Button
                            type="submit"
                            disabled={processing}
                            className={primaryButtonClassName}
                        >
                            {processing && <Spinner />}
                            発行する
                        </Button>
                        <Button
                            type="button"
                            variant="link"
                            disabled={processing}
                            onClick={onClose}
                            className="text-library-ink h-11 text-lg font-normal underline"
                        >
                            やめる
                        </Button>
                    </div>
                </form>
            </DialogContent>
        </Dialog>
    );
}

type CompleteDialogProps = {
    user: User;
    temporaryPassword: string;
    onComplete: () => void;
};

/**
 * 発行した仮パスワードを見せる枠。
 * 書き写す前に消えないよう、「完了」を押したときだけ閉じる
 */
export function TemporaryPasswordCompleteDialog({
    user,
    temporaryPassword,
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
                    仮パスワードを発行しました
                </DialogTitle>
                <SuccessMark />

                <dl className={listClassName}>
                    <DetailRow label="利用者ID">{user.user_card_id}</DetailRow>
                    <DetailRow label="名前">{user.name}</DetailRow>
                    <DetailRow label="仮パスワード">
                        <TemporaryPassword value={temporaryPassword} />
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
