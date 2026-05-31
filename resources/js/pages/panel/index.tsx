import { useForm } from '@inertiajs/react'
import PanelLayout from '@/layouts/panel-layout'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'

interface Todo {
    id: string
    title: string
    done: boolean
}

interface Props {
    todos: Todo[]
}

export default function TodoIndex({ todos }: Props) {
    const form = useForm({ title: '' })

    function submit(e: React.FormEvent) {
        e.preventDefault()
        form.post('/panel/todos', { onSuccess: () => form.reset('title') })
    }

    return (
        <PanelLayout breadcrumbs={[{ title: 'Görevler', href: '/panel/todos' }]}>
            <div className="space-y-6 p-4">
                <h1 className="text-xl font-semibold">Görevler</h1>

                <form onSubmit={submit} className="flex gap-2">
                    <Input
                        value={form.data.title}
                        onChange={(e) => form.setData('title', e.target.value)}
                        placeholder="Yeni görev..."
                    />
                    <Button type="submit" disabled={form.processing}>
                        Ekle
                    </Button>
                </form>

                <ul className="space-y-1">
                    {todos.map((todo) => (
                        <li key={todo.id} className="rounded border px-3 py-2">
                            {todo.title}
                        </li>
                    ))}
                </ul>
            </div>
        </PanelLayout>
    )
}
