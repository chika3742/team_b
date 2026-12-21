import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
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
import { store } from '@/routes/login';

type Props = {
    status?: string;
};

export default function Login({ status }: Props) {
    return (
        <>
            <Head title="ログイン" />

            <Form {...store.form()} resetOnSuccess={['password']}>
                {({ processing, errors }) => (
                    <>
                        <div>
                            <Label
                                htmlFor="user_card_id"
                                className={authLabelClassName}
                            >
                                利用者ID
                            </Label>
                            <Input
                                id="user_card_id"
                                type="text"
                                name="user_card_id"
                                required
                                autoFocus
                                autoComplete="username"
                                placeholder="利用者ID"
                                aria-invalid={
                                    errors.user_card_id ? true : undefined
                                }
                                aria-describedby={
                                    errors.user_card_id
                                        ? 'user_card_id-error'
                                        : undefined
                                }
                                className={authInputClassName}
                            />
                            <InputError
                                id="user_card_id-error"
                                message={errors.user_card_id}
                                className={authErrorClassName}
                            />
                        </div>

                        <div className="mt-10 md:mt-11.5">
                            <Label
                                htmlFor="password"
                                className={authLabelClassName}
                            >
                                パスワード
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoComplete="current-password"
                                placeholder="パスワード"
                                aria-invalid={
                                    errors.password ? true : undefined
                                }
                                aria-describedby={
                                    errors.password
                                        ? 'password-error'
                                        : undefined
                                }
                                className={authInputClassName}
                                toggleClassName={authToggleClassName}
                            />
                            <InputError
                                id="password-error"
                                message={errors.password}
                                className={authErrorClassName}
                            />
                        </div>

                        <p className="mt-4 text-center text-base text-balance md:mr-6.75 md:text-right">
                            パスワードを忘れた場合は、窓口でお問い合わせください
                        </p>

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="login-button"
                            className={cn(
                                authSubmitClassName,
                                'md:mt-15 md:w-67.5',
                            )}
                        >
                            {processing && <Spinner />}
                            ログイン
                        </Button>
                    </>
                )}
            </Form>

            {status && (
                <div className="mt-6 text-center text-base font-medium text-green-700">
                    {status}
                </div>
            )}
        </>
    );
}

Login.layout = {
    title: 'ログイン',
};
