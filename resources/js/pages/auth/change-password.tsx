import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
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
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-2">
                            <Label htmlFor="password">新しいパスワード</Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoFocus
                                autoComplete="new-password"
                                aria-describedby="password-hint"
                                passwordrules={passwordRules}
                            />
                            <p
                                id="password-hint"
                                className="text-muted-foreground text-sm"
                            >
                                8文字以上
                            </p>
                            <InputError message={errors.password} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="password_confirmation">
                                新しいパスワード(確認のためもう一度)
                            </Label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autoComplete="new-password"
                                passwordrules={passwordRules}
                            />
                        </div>

                        <Button
                            type="submit"
                            className="w-full"
                            disabled={processing}
                            data-test="change-password-button"
                        >
                            {processing && <Spinner />}
                            パスワードを変更する
                        </Button>
                    </>
                )}
            </Form>

            <div className="mt-6 text-center">
                <TextLink href={logout()} as="button" className="text-sm">
                    ログアウト
                </TextLink>
            </div>
        </>
    );
}

ChangePassword.layout = {
    title: 'パスワードの変更',
    description:
        '仮パスワードでログインしています。自分だけのパスワードに変更してください',
};
