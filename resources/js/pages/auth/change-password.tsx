import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import {
    authErrorClassName,
    authInputClassName,
    authLabelClassName,
    authSubmitClassName,
    authToggleClassName,
} from '@/layouts/auth/auth-form-styles';
import { cn } from '@/lib/utils';
import { logout } from '@/routes';
import { update } from '@/routes/password/change';

type Props = {
    passwordRules: string;
};

export default function ChangePassword({ passwordRules }: Props) {
    return (
        <>
            <Head title="パスワードの変更" />

            <Form
                {...update.form()}
                resetOnError={['password', 'password_confirmation']}
            >
                {({ processing, errors }) => (
                    <>
                        <div>
                            <Label
                                htmlFor="password"
                                className={authLabelClassName}
                            >
                                新しいパスワード
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoFocus
                                autoComplete="new-password"
                                placeholder="パスワード"
                                aria-invalid={
                                    errors.password ? true : undefined
                                }
                                aria-describedby={
                                    errors.password
                                        ? 'password-hint password-error'
                                        : 'password-hint'
                                }
                                passwordrules={passwordRules}
                                className={authInputClassName}
                                toggleClassName={authToggleClassName}
                            />
                            <p
                                id="password-hint"
                                className="mt-1 ml-3 text-base"
                            >
                                8文字以上
                            </p>
                            <InputError
                                id="password-error"
                                message={errors.password}
                                className={authErrorClassName}
                            />
                        </div>

                        <div className="mt-3 md:mt-4.5">
                            <Label
                                htmlFor="password_confirmation"
                                className={authLabelClassName}
                            >
                                新しいパスワード（再入力）
                            </Label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autoComplete="new-password"
                                placeholder="パスワード"
                                passwordrules={passwordRules}
                                className={authInputClassName}
                                toggleClassName={authToggleClassName}
                            />
                        </div>

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="change-password-button"
                            className={cn(
                                authSubmitClassName,
                                'md:mt-19.5 md:w-55.25',
                            )}
                        >
                            {processing && <Spinner />}
                            登録
                        </Button>
                    </>
                )}
            </Form>

            <div className="mt-8 text-center">
                <TextLink
                    href={logout()}
                    as="button"
                    className="text-library-ink text-base"
                >
                    ログアウト
                </TextLink>
            </div>
        </>
    );
}

ChangePassword.layout = {
    title: 'パスワードの変更',
    description: '初回ログインのため、パスワードを設定してください。',
};
