@extends('layouts.app', ['title' => 'Clientes'])

@section('content')
    <div class="mb-3">
        <a href="{{ route('customers.create') }}" class="btn btn-primary">Novo cliente</a>
    </div>

    <div class="table-responsive bg-white border rounded">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>
                            <img
                                src="{{ asset('storage/'.$customer->photo) }}"
                                alt="{{ $customer->name }}"
                                class="customer-photo rounded"
                            >
                        </td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td class="text-end">
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">
                                Editar
                            </a>

                            <form
                                action="{{ route('customers.destroy', $customer) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Deseja excluir este cliente?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Nenhum cliente cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
